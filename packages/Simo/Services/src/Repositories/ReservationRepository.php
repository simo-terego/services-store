<?php

namespace Simo\Services\Repositories;

use Simo\Services\Models\Reservation;
use Simo\Services\Support\PhoneHelper;
use Webkul\Core\Eloquent\Repository;

class ReservationRepository extends Repository
{
    public function model()
    {
        return Reservation::class;
    }

    public function findByReference(string $reference): ?Reservation
    {
        return $this->model->where('reference', $reference)->first();
    }

    public function findByReferenceAndPhone(string $reference, string $phone): ?Reservation
    {
        $reservation = $this->model
            ->with(['service', 'files'])
            ->where('reference', strtoupper(trim($reference)))
            ->first();

        if (! $reservation) {
            return null;
        }

        $inputPhone = PhoneHelper::normalizeComparable($phone);
        $storedPhone = PhoneHelper::normalizeComparable($reservation->phone);

        if ($inputPhone === '' || $inputPhone !== $storedPhone) {
            return null;
        }

        return $reservation;
    }

    public function getFiltered(?string $status = null, int $perPage = 20)
    {
        $query = $this->model->with('service')->orderByDesc('created_at');

        if ($status && in_array($status, Reservation::STATUSES, true)) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

    public function countByStatus(): array
    {
        $counts = $this->model
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $result = [];

        foreach (Reservation::STATUSES as $status) {
            $result[$status] = (int) ($counts[$status] ?? 0);
        }

        return $result;
    }

    public function nextReference(): string
    {
        $prefix = 'RES-'.now()->format('Ymd').'-';

        $latest = $this->model
            ->where('reference', 'like', $prefix.'%')
            ->orderByDesc('reference')
            ->value('reference');

        $nextNumber = $latest ? ((int) substr($latest, strlen($prefix))) + 1 : 1;

        return sprintf('%s%04d', $prefix, $nextNumber);
    }
}
