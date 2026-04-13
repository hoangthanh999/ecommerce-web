<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id'); // dùng cho update

        return [
            'proname' => [
                'bail',
                'required',
                'string',
                'min:10',
                'max:20',
                'regex:/^[\p{L}\d\s]+$/u', // chỉ chữ cái có dấu, số, khoảng trắng
                Rule::unique('products', 'proname')->ignore($id),
            ],

            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2000'], // ✅ để riêng

            'price' => ['bail', 'required', 'numeric', 'between:100000,1000000'],

            'cateid' => ['bail', 'required', 'exists:categories,cateid'],

            'brandid' => ['bail', 'nullable', 'exists:brands,id'],

            'description' => [
                'bail',
                'required',
                'string',
                'not_regex:/[\$#@]/' // không chứa $, #, @
            ],
        ];
    }



    public function messages(): array
    {
        return [
            'proname.required' => 'Tên sản phẩm là bắt buộc',
            'proname.min' => 'Tên sản phẩm phải từ 10 ký tự trở lên',
            'proname.max' => 'Tên sản phẩm không vượt quá 20 ký tự',
            'proname.unique' => 'Tên sản phẩm đã tồn tại',
            'proname.regex' => 'Tên sản phẩm chỉ được chứa chữ cái, số và khoảng trắng',

            'price.required' => 'Giá sản phẩm là bắt buộc',
            'price.numeric' => 'Giá phải là số',
            'price.between' => 'Giá sản phẩm phải từ 100.000 đến 1.000.000',

            'cateid.required' => 'Loại sản phẩm là bắt buộc',
            'cateid.exists' => 'Loại sản phẩm không tồn tại',

            'brandid.exists' => 'Thương hiệu không hợp lệ',

            'description.required' => 'Mô tả sản phẩm là bắt buộc',
            'description.not_regex' => 'Mô tả không được chứa các ký tự đặc biệt như $, #, @',
            'image.image' => 'File phải là hình ảnh',
            'image.mimes' => 'Ảnh chỉ chấp nhận định dạng: jpeg, png, jpg, gif, svg',
            'image.max' => 'Dung lượng ảnh tối đa là 2000KB',
        ];
    }
}
