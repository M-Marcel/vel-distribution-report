<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\DTOs\CommissionReportFilterDTO;
use Illuminate\Foundation\Http\FormRequest;

final class CommissionReportRequest extends FormRequest
{
    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'distributor' => ['nullable', 'string', 'max:255'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'invoice' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function toDTO(): CommissionReportFilterDTO
    {
        return new CommissionReportFilterDTO(
            distributorSearch: $this->validated('distributor'),
            dateFrom: $this->validated('date_from'),
            dateTo: $this->validated('date_to'),
            invoiceNumber: $this->validated('invoice'),
            perPage: 20,
        );
    }
}
