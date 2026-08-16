<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'mssv' => $this->mssv,
            'ho_ten' => trim(
                ($this->middle_name ?? '') . ' ' . $this->first_name
            ),
            'lop' => $this->class_name,
        ];
    }
}
