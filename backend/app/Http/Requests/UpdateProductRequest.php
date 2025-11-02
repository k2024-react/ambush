<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(User::ROLE_ADMIN) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Product $product */
        $product = $this->route('product');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($product->id)],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'description' => ['nullable', 'string'],
            'specs' => ['nullable', 'array'],
            'specs.*' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'mrp' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'featured' => ['sometimes', 'boolean'],
            'status' => ['required', 'in:draft,published,archived'],
            'images' => ['nullable', 'array'],
            'images.*' => ['file', 'image', 'max:5120'],
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => ['integer', Rule::exists('product_images', 'id')->where(fn ($query) => $query->where('product_id', $product->id))],
            'primary_image_id' => ['nullable', 'integer', Rule::exists('product_images', 'id')->where(fn ($query) => $query->where('product_id', $product->id))],
        ];
    }

    protected function prepareForValidation(): void
    {
        $specs = $this->input('specs');

        if (is_string($specs)) {
            $decoded = json_decode($specs, true);
            $specs = json_last_error() === JSON_ERROR_NONE ? $decoded : $specs;
        }

        $this->merge([
            'slug' => $this->filled('slug') ? $this->input('slug') : null,
            'specs' => is_array($specs) ? array_filter($specs, fn ($value) => $value !== null && $value !== '') : null,
        ]);
    }
}
