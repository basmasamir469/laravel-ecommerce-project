<?php

namespace App\Repositories;

use App\Contracts\ProductRepositoryInterface;
use App\Enums\ProductStatus;
use App\Models\Products;
use Illuminate\Support\Facades\File;

class ProductRepository implements ProductRepositoryInterface
{
    protected $attributes = [
        'name' => 'name',
        'url' => 'url',
        'description' => 'small_description',
        'price' => 'price',
        'discount' => 'Discount',
        'priority' => 'priority',
        'title' => 'meta_title',
        'meta_description' => 'meta_description',
        'keywords' => 'meta_keyword',
        'rating' => 'rating',
        'delivery_charges' => 'delivery_charges',
        'additional_info' => 'additional_info',
    ];

    public function getByStatus($status, $perPage = 10)
    {
        $query = Products::query();

        if (is_array($status)) {
            $query->whereIn('status', $status);
        } else {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

    public function getById($id)
    {
        return Products::findOrFail($id);
    }

    public function create(array $attributes, array $files)
    {
        $product = new Products();
        $this->fillProduct($product, $attributes, true);
        $this->storeImages($product, $files, false);
        $product->save();

        return $product;
    }

    public function update($id, array $attributes, array $files)
    {
        $product = Products::findOrFail($id);
        $this->fillProduct($product, $attributes, false);
        $this->storeImages($product, $files, true);
        $product->save();

        return $product;
    }

    public function moveToRecycleBin($id)
    {
        $product = Products::findOrFail($id);
        $product->status = ProductStatus::RECYCLED;
        $product->save();

        return $product;
    }

    public function restore($id)
    {
        $product = Products::findOrFail($id);
        $product->status = ProductStatus::ACTIVE;
        $product->save();

        return $product;
    }

    public function delete($id)
    {
        $product = Products::findOrFail($id);

        return $product->delete();
    }

    protected function fillProduct(Products $product, array $attributes, $creating)
    {
        foreach ($this->attributes as $field => $input) {
            $product->{$field} = isset($attributes[$input]) ? $attributes[$input] : null;
        }

        $product->status = !empty($attributes['status']) ? ProductStatus::ACTIVE : ProductStatus::HIDDEN;
    }

    protected function storeImages(Products $product, array $files, $replaceExisting)
    {
        foreach (range(1, 4) as $number) {
            $key = 'image'.$number;
            if (!isset($files[$key])) {
                continue;
            }

            if ($replaceExisting && $product->{$key}) {
                $destination = 'Uploads/Products/'.$product->{$key};
                if (File::exists($destination)) {
                    File::delete($destination);
                }
            }

            $extension = $files[$key]->getClientOriginalExtension();
            $filename = $product->url.'-'.$number.'-.'.$extension;
            $files[$key]->move('Uploads/Products/', $filename);
            $product->{$key} = $filename;
        }
    }
}
