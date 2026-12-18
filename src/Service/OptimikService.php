<?php

namespace App\Service;

use Symfony\Component\HttpClient\HttpOptions;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class OptimikService
{
    public function __construct(private HttpClientInterface $httpClient, private readonly string $url, private readonly CacheInterface $cache)
    {
        $this->httpClient = $this->httpClient->withOptions((new HttpOptions())
            ->setBaseUri($this->url)
            ->toArray()
        );
    }

    public function getBulkSheets(string $ids, string $product = null)
    {
        $url = '/orders/sheets?id=' . $ids;

        if($product){
            $url .= '&searchProduct=' . $product;
        }

        return $this->cache->get('optimik_' . md5($url), function (ItemInterface $item) use ($url){
            $data = $this->httpClient->request('GET', $url)->toArray();
            $ttl = count($data) ? 60 * 60 * 2 : 60;
            $item->expiresAfter($ttl);
            return $data;
        });
    }

    public function getBulkBorders(string $ids, string $product = null)
    {
        $url = '/orders/borders?id=' . $ids;

        if($product){
            $url .= '&searchProduct=' . $product;
        }

        return $this->cache->get('optimik_' . md5($url), function (ItemInterface $item) use ($url){
            $data = $this->httpClient->request('GET', $url)->toArray();
            $ttl = count($data) ? 60 * 60 * 2 : 60;
            $item->expiresAfter($ttl);
            return $data;
        });
    }

    public function getBOMForSku(string $sku)
    {
        $url = '/products/elements/' . $sku;

        return $this->httpClient->request('GET', $url)->toArray();
    }

    public function getUsedSheets(int $l, int $w, string $m)
    {
        return $this->httpClient->request('GET', '/orders/search-sheet?length=' . $l . '&width=' . $w . '&material=' . $m)->toArray();
    }
}
