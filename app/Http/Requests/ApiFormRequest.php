<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class ApiFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @param  array<string, string>  $aliases
     */
    protected function mergeCamelCase(array $aliases): void
    {
        foreach ($aliases as $snake => $camel) {
            if (! $this->exists($snake) && $this->exists($camel)) {
                $this->merge([$snake => $this->input($camel)]);
            }
        }
    }
}
