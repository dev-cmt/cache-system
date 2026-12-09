<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">
    <channel>
        <title>{{ env('APP_NAME') }}</title>
        <link>{{ env('APP_URL') }}</link>
        <description>All Products from {{ env('APP_NAME') }}</description>
        @if(count($products) > 0)
            @foreach($products as $product)
                @php
                    $mainImage = '';
                    if (!empty($product->get_image) && is_object($product->get_image) && !empty($product->get_image->file_url)) {
                        $mainImage = $product->get_image->file_url;
                    } elseif (!empty($product->image_url)) {
                        $mainImage = $product->image_url;
                    } elseif (!empty($product->image)) {
                        $mainImage = $product->image;
                    }
                    if ($mainImage) {
                        $mainImage = \Illuminate\Support\Str::startsWith($mainImage, ['http://', 'https://']) ? $mainImage : asset($mainImage);
                    }

                    $galleryImages = [];
                    $rawGallery = $product->gallery_images ?? $product->image_gallery ?? $product->images ?? [];
                    if (is_string($rawGallery)) {
                        $decoded = json_decode($rawGallery, true);
                        $rawGallery = is_array($decoded) ? $decoded : explode(',', $rawGallery);
                    }
                    if (is_iterable($rawGallery)) {
                        foreach ($rawGallery as $gImg) {
                            $url = null;
                            if (is_string($gImg) && trim($gImg) !== '') {
                                $url = trim($gImg);
                            } elseif (is_array($gImg) && !empty($gImg['file_url'])) {
                                $url = trim($gImg['file_url']);
                            } elseif (is_array($gImg) && !empty($gImg['image'])) {
                                $url = trim($gImg['image']);
                            } elseif (is_object($gImg) && !empty($gImg->file_url)) {
                                $url = trim($gImg->file_url);
                            } elseif (is_object($gImg) && !empty($gImg->image)) {
                                $url = trim($gImg->image);
                            }
                            if ($url) {
                                $fullUrl = \Illuminate\Support\Str::startsWith($url, ['http://', 'https://']) ? $url : asset($url);
                                if ($fullUrl && $fullUrl !== $mainImage && !in_array($fullUrl, $galleryImages, true)) {
                                    $galleryImages[] = $fullUrl;
                                }
                            }
                        }
                    }

                    if (!empty($product->get_product_attributes) && is_iterable($product->get_product_attributes)) {
                        foreach ($product->get_product_attributes as $attr) {
                            $vImg = is_object($attr) ? ($attr->variant_image ?? null) : ($attr['variant_image'] ?? null);
                            if ($vImg) {
                                $fullVUrl = \Illuminate\Support\Str::startsWith($vImg, ['http://', 'https://']) ? $vImg : asset($vImg);
                                if ($fullVUrl && $fullVUrl !== $mainImage && !in_array($fullVUrl, $galleryImages, true)) {
                                    $galleryImages[] = $fullVUrl;
                                }
                            }
                        }
                    }

                    $price = $product->sale_price > 0 ? $product->sale_price : $product->price;
                @endphp
                <item>
                    <g:id>{{ $product->id ?? null }}</g:id>
                    <g:title><![CDATA[{{ $product->name ?? '' }}]]></g:title>
                    <g:description><![CDATA[{{ \Illuminate\Support\Str::words(strip_tags($product->description ?? ''), 150, '...') }}]]></g:description>
                    <g:link>{{ route('product.details', [$product->slug, $product->id]) }}</g:link>
                    <g:image_link>{{ $mainImage }}</g:image_link>
                    @foreach(array_slice($galleryImages, 0, 10) as $gLink)
                        <g:additional_image_link>{{ $gLink }}</g:additional_image_link>
                    @endforeach
                    <g:brand>{{ env('APP_NAME') }}</g:brand>
                    <g:condition>new</g:condition>
                    <g:availability>{{ (int) ($product->total_stock ?? 0) > 0 ? 'in stock' : 'out of stock' }}</g:availability>
                    <g:price>{{ number_format((float) $price, 2, '.', '') }} BDT</g:price>
                </item>
            @endforeach
        @endif
    </channel>
</rss>
