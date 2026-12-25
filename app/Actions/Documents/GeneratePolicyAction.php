<?php

namespace App\Actions\Documents;

use App\Models\GeneratedDocument;
use App\Models\Site;

/**
 * GeneratePolicyAction creates a simple KVKK policy markdown document.
 */
class GeneratePolicyAction
{
    public function execute(Site $site, array $data = []): GeneratedDocument
    {
        $company = $data['company'] ?? ($site->name ?: 'Şirket');
        $contactEmail = $data['contact_email'] ?? 'info@example.com';
        $website = $data['website'] ?? $site->url;
        $type = $data['type'] ?? 'kvkk';

        $markdown = match ($type) {
            'gizlilik' => $this->buildPrivacyMarkdown($company, $website, $contactEmail),
            'cerez' => $this->buildCookieMarkdown($company, $website, $contactEmail),
            default => $this->buildKvkkMarkdown($company, $website, $contactEmail),
        };

        return GeneratedDocument::create([
            'site_id' => $site->id,
            'type' => $type,
            'title' => $this->titleFor($type),
            'content_markdown' => $markdown,
            'generated_at' => now(),
        ]);
    }

    private function titleFor(string $type): string
    {
        return match ($type) {
            'gizlilik' => 'Gizlilik Politikası',
            'cerez' => 'Çerez Politikası',
            default => 'KVKK Aydınlatma Metni',
        };
    }

    private function buildKvkkMarkdown(string $company, string $website, string $contactEmail): string
    {
        return <<<MD
# KVKK Aydınlatma Metni

Bu metin, {$company} tarafından {$website} adresi üzerinden sunulan hizmetlerde kişisel verilerin işlenmesine ilişkin bilgilendirme amacıyla hazırlanmıştır.

## İşlenen Kişisel Veriler
- Kimlik ve iletişim bilgileri (ad, soyad, e-posta, telefon)
- Talep ve mesaj içerikleri
- Çerez (cookie) ve ziyaret verileri

## İşleme Amaçları
- İletişim taleplerini yanıtlamak
- Hizmet kalitesini artırmak
- Yasal yükümlülükleri yerine getirmek

## Aktarım
Kişisel veriler, mevzuata uygun şekilde yetkili kurumlar ve hizmet sağlayıcılarla paylaşılabilir.

## Saklama Süresi
Veriler, ilgili mevzuatta belirtilen süreler boyunca saklanır.

## Haklarınız
KVKK kapsamında haklarınıza ilişkin taleplerinizi {$contactEmail} adresinden iletebilirsiniz.
MD;
    }

    private function buildPrivacyMarkdown(string $company, string $website, string $contactEmail): string
    {
        return <<<MD
# Gizlilik Politikası

Bu politika, {$company} tarafından {$website} adresinde sunulan hizmetlerde kişisel verilerin işlenmesine ilişkin esasları açıklar.

## Toplanan Veriler
- Hesap ve iletişim bilgileri
- Ziyaret ve kullanım verileri
- Talep ve destek kayıtları

## Kullanım Amaçları
- Hizmetin sunulması ve geliştirilmesi
- Güvenlik ve suistimal önleme
- Yasal yükümlülüklerin yerine getirilmesi

## İletişim
Gizlilik taleplerinizi {$contactEmail} adresinden iletebilirsiniz.
MD;
    }

    private function buildCookieMarkdown(string $company, string $website, string $contactEmail): string
    {
        return <<<MD
# Çerez Politikası

Bu politika, {$company} tarafından {$website} adresinde kullanılan çerezlere ilişkin bilgilendirme amacıyla hazırlanmıştır.

## Çerez Türleri
- Zorunlu çerezler
- Performans ve analitik çerezler
- İşlevsellik çerezleri

## Yönetim
Tarayıcı ayarlarınız üzerinden çerez tercihlerinizi yönetebilirsiniz.

## İletişim
Çerez politikası ile ilgili taleplerinizi {$contactEmail} adresinden iletebilirsiniz.
MD;
    }
}
