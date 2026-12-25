# ComplianceScanner API Dokümantasyonu (Sade)

**Base URL:** `http://localhost`  
**Auth:** Bearer Token (Sanctum)

---

## 1) Token Oluşturma

**URL:** `/api/auth/token`  
**Method:** `POST`  
**Auth:** Hayır  

**Request (JSON)**
```json
{
  "email": "user@example.com",
  "password": "password"
}
```

**Response (200)**
```json
{
  "token": "plain_text_token_here",
  "token_type": "Bearer"
}
```

**Olası Hata Kodları**
- `401` Geçersiz kimlik bilgileri
- `422` Eksik/yanlış format alan

---

## 2) Site Oluştur

**URL:** `/api/sites`  
**Method:** `POST`  
**Auth:** Evet (Bearer)  

**Request (JSON)**
```json
{
  "url": "http://example.com",
  "name": "Example"
}
```

**Response (201)**
```json
{
  "data": {
    "id": 1,
    "user_id": 1,
    "url": "http://example.com",
    "name": "Example",
    "last_scanned_at": null,
    "created_at": "2026-02-05T13:30:00.000000Z",
    "updated_at": "2026-02-05T13:30:00.000000Z"
  }
}
```

**Olası Hata Kodları**
- `401` Unauthenticated
- `422` Validation hatası (url eksik/invalid)

---

## 3) Site Listeleme

**URL:** `/api/sites`  
**Method:** `GET`  
**Auth:** Evet (Bearer)  

**Response (200)**
```json
{
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "url": "http://example.com",
      "name": "Example",
      "last_scanned_at": null,
      "created_at": "2026-02-05T13:30:00.000000Z",
      "updated_at": "2026-02-05T13:30:00.000000Z"
    }
  ]
}
```

**Olası Hata Kodları**
- `401` Unauthenticated

---

## 4) Scan Başlat

**URL:** `/api/scans/start`  
**Method:** `POST`  
**Auth:** Evet (Bearer)  

**Request (JSON)**
```json
{
  "site_id": 1,
  "url": "http://example.com"
}
```

**Response (200)**
```json
{
  "data": {
    "id": 10,
    "site_id": 1,
    "status": "completed",
    "risk_score": 60,
    "target_url": "http://example.com",
    "started_at": "2026-02-05T13:40:00.000000Z",
    "finished_at": "2026-02-05T13:40:02.000000Z",
    "created_at": "2026-02-05T13:40:00.000000Z",
    "updated_at": "2026-02-05T13:40:02.000000Z",
    "site": { "...": "..." },
    "findings": [ { "...": "..." } ]
  }
}
```

**Olası Hata Kodları**
- `401` Unauthenticated
- `403` Yetkisiz (site size ait değil)
- `422` Validation/SSRF hatası

---

## 5) Scan Listeleme

**URL:** `/api/scans`  
**Method:** `GET`  
**Auth:** Evet (Bearer)  

**Response (200)**
```json
{
  "data": [
    {
      "id": 10,
      "site_id": 1,
      "status": "completed",
      "risk_score": 60,
      "target_url": "http://example.com",
      "created_at": "2026-02-05T13:40:00.000000Z",
      "updated_at": "2026-02-05T13:40:02.000000Z"
    }
  ]
}
```

**Olası Hata Kodları**
- `401` Unauthenticated

---

## 6) Scan Detayı

**URL:** `/api/scans/{scan}`  
**Method:** `GET`  
**Auth:** Evet (Bearer)  

**Response (200)**
```json
{
  "data": {
    "id": 10,
    "site_id": 1,
    "status": "completed",
    "risk_score": 60,
    "target_url": "http://example.com",
    "started_at": "2026-02-05T13:40:00.000000Z",
    "finished_at": "2026-02-05T13:40:02.000000Z",
    "site": { "...": "..." },
    "findings": [ { "...": "..." } ]
  }
}
```

**Olası Hata Kodları**
- `401` Unauthenticated
- `403` Yetkisiz
- `404` Kayıt yok

---

## 7) Scan Findings

**URL:** `/api/scans/{scan}/findings`  
**Method:** `GET`  
**Auth:** Evet (Bearer)  

**Response (200)**
```json
{
  "data": [
    {
      "id": 101,
      "scan_id": 10,
      "type": "cookie",
      "title": "Cookie kullanımı tespit edildi",
      "severity": "medium",
      "evidence": "document.cookie",
      "meta": { "cookie_script": true }
    }
  ]
}
```

**Olası Hata Kodları**
- `401` Unauthenticated
- `403` Yetkisiz
- `404` Kayıt yok

---

## 8) Doküman Üret

**URL:** `/api/documents/generate`  
**Method:** `POST`  
**Auth:** Evet (Bearer)  

**Request (JSON)**
```json
{
  "site_id": 1,
  "type": "kvkk"
}
```

**Response (200)**
```json
{
  "data": {
    "id": 55,
    "site_id": 1,
    "type": "kvkk",
    "title": "KVKK Aydınlatma Metni",
    "content_markdown": "# KVKK Aydınlatma Metni\n...",
    "generated_at": "2026-02-05T13:45:00.000000Z"
  }
}
```

**Olası Hata Kodları**
- `401` Unauthenticated
- `403` Yetkisiz
- `422` Validation hatası (`type` yanlış vb.)
