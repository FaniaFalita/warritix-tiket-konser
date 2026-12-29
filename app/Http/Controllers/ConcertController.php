<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use App\Models\Order;
use App\Models\OrderSeat;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ConcertController extends Controller
{
    public function show(string $slug)
    {
        Order::releaseExpired();
        $concert = $this->findConcert($slug);

        return view('concerts.show', [
            'concert'     => $concert,
            'ticketTypes' => $this->ticketTypes($concert),
            'terms'       => config('concerts.terms'),
        ]);
    }

    public function seats(Request $request, string $slug)
    {
        $concert = $this->findConcert($slug);
        $types   = $this->ticketTypes($concert);

        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys($types))],
            'quantity' => ['required', 'integer', 'between:1,6'],
        ]);

        Order::releaseExpired();

        $category = $types[$data['category']];
        $perRow   = config('concerts.seats_per_row');
        $taken    = OrderSeat::where('concert_slug', $slug)->pluck('seat')->all();

        $allowedSeats = $this->buildSectionSeatIds($category);
        $rows = [];

        foreach ($allowedSeats as $row => $numbers) {
            $seats = [];
            foreach ($numbers as $number) {
                $id = $row . $number;
                $seats[] = [
                    'id'     => $id,
                    'number' => $number,
                    'taken'  => in_array($id, $taken, true),
                ];
            }
            $rows[$row] = $seats;
        }

        return view('concerts.seats', [
            'concert'     => $concert,
            'category'    => $category,
            'categoryKey' => $data['category'],
            'quantity'    => (int) $data['quantity'],
            'rows'        => $rows,
            'perRow'      => $perRow,
        ]);
    }

    public function checkout(Request $request, string $slug)
    {
        $concert = $this->findConcert($slug);
        $types   = $this->ticketTypes($concert);

        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys($types))],
            'quantity' => ['required', 'integer', 'between:1,6'],
            'seats'    => ['required', 'array'],
            'seats.*'  => ['string', 'distinct', 'regex:/^[A-Z][0-9]{1,3}$/'],
        ]);

        $category = $types[$data['category']];
        $quantity = (int) $data['quantity'];
        $seats    = $data['seats'];

        if (count($seats) !== $quantity) {
            return back()->withErrors([
                'seats' => 'Pilih tepat ' . $quantity . ' kursi.',
            ]);
        }

        // Validasi kursi berdasarkan kapasitas section yang diatur admin
        $allowedSeats = $this->buildSectionSeatIds($category);
        $validSeatIds = [];
        foreach ($allowedSeats as $row => $numbers) {
            foreach ($numbers as $num) {
                $validSeatIds[] = $row . $num;
            }
        }

        foreach ($seats as $seat) {
            if (! in_array($seat, $validSeatIds, true)) {
                return back()->withErrors([
                    'seats' => 'Kursi ' . $seat . ' tidak valid atau di luar kapasitas section ini.',
                ]);
            }
        }

        sort($seats, SORT_NATURAL);
        Order::releaseExpired();

        try {
            $order = DB::transaction(function () use (
                $request,
                $slug,
                $concert,
                $category,
                $quantity,
                $seats
            ) {
                $order = Order::create([
                    'code'         => 'WRX-' . strtoupper(Str::random(8)),
                    'user_id'      => $request->user()->id,
                    'concert_slug' => $slug,
                    'concert_name' => $concert['name'],
                    'ticket_type'  => $category['label'],
                    'quantity'     => $quantity,
                    'unit_price'   => $category['price'],
                    'total'        => $category['price'] * $quantity,
                    'seat_list'    => $seats,
                    'status'       => 'pending',
                    'expires_at'   => now()->addMinutes(15),
                ]);

                foreach ($seats as $seat) {
                    $order->seats()->create([
                        'concert_slug' => $slug,
                        'seat'         => $seat,
                    ]);
                }

                return $order;
            });
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            return back()->withErrors([
                'seats' => 'Maaf, salah satu kursi baru saja dipesan orang lain. Silakan pilih kursi lain.',
            ]);
        }

        return redirect()->route('orders.pay', $order);
    }

    private function findConcert(string $slug): array
    {
        $concert = Concert::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return $concert->toArray();
    }

    private function ticketTypes(array $concert): array
    {
        $types        = config('concerts.ticket_types');
        $perRow       = config('concerts.seats_per_row');
        $customSeats  = $concert['section_seats'] ?? [];
        $takenSeats   = OrderSeat::where('concert_slug', $concert['slug'])->pluck('seat')->all();

        foreach ($types as $key => $type) {
            $defaultTotal = count($type['rows']) * $perRow;
            $totalSeats   = isset($customSeats[$key]) ? (int) $customSeats[$key] : $defaultTotal;

            $types[$key]['price']       = $concert['price'] + $type['extra'];
            $types[$key]['total_seats'] = $totalSeats;

            // Hitung kursi yang sudah terpesan di section ini
            $allowed = $this->buildSectionSeatIds($types[$key]);
            $sectionIds = [];
            foreach ($allowed as $r => $nums) {
                foreach ($nums as $n) {
                    $sectionIds[] = $r . $n;
                }
            }
            $takenCount = count(array_intersect($sectionIds, $takenSeats));
            $types[$key]['available_seats'] = max(0, $totalSeats - $takenCount);
        }

        return $types;
    }

    /**
     * Membagi total kursi section ke baris-baris yang tersedia (misal 10 per baris).
     */
    private function buildSectionSeatIds(array $category): array
    {
        $perRow     = config('concerts.seats_per_row');
        $rows       = $category['rows'];
        $totalSeats = $category['total_seats'] ?? (count($rows) * $perRow);

        $result    = [];
        $remaining = $totalSeats;
        $rowCount  = count($rows);

        foreach ($rows as $index => $row) {
            if ($remaining <= 0) {
                break;
            }

            // Jika di baris terakhir masih ada sisa lebih dari $perRow (karena admin input besar), tampung di baris terakhir
            if ($index === $rowCount - 1) {
                $countInThisRow = $remaining;
            } else {
                $countInThisRow = min($perRow, $remaining);
            }

            $result[$row] = range(1, $countInThisRow);
            $remaining   -= $countInThisRow;
        }

        return $result;
    }
}