<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'brandname' => [
                'required',
                'min:10',
                'max:20',
                Rule::unique('brands', 'brandname')->ignore($id),
            ],
            'description' => [
                'bail',
                'required',
                'regex:/^[^@#$]*$/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'brandname.required' => 'Tên thương hiệu là bắt buộc.',
            'brandname.min' => 'Tên thương hiệu phải từ 10 ký tự.',
            'brandname.max' => 'Tên thương hiệu tối đa 20 ký tự.',
            'brandname.unique' => 'Tên thương hiệu đã tồn tại.',
            'description.required' => 'Mô tả là bắt buộc.',
            'description.regex' => 'Mô tả không được chứa ký tự @, #, $.',
        ];
    }
}
