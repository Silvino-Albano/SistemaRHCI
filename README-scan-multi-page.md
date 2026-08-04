# Scan Dokumentu Multi-Página (Plustek TWAIN)

## Konteksto

Ita ona iha `scan_bridge.py` (ponte lokál TWAIN) + botaun "Scan Direta" iha
tab Dokumentu, maibe mesak suporta **1 página** kada scan. Hau extende ba
**multi-página** — scan bara-barak página, kombina ba PDF **ida** antes upload.

## Saida mak muda

### 1) `scan-bridge/scan_bridge.py`
Endpoint FOUN `/scan_page` — retorna imajen **PNG** (la'ós PDF), atu bele
kombina barak página iha browser antes konverte final ba PDF. Endpoint
antigu `/scan` (single-page → PDF diretu) **kontinua hela**, la muda.

### 2) `resources/views/employees/show.blade.php`
- Adisiona `jsPDF` CDN library (kombina imajen ba PDF, browser-side).
- Modal foun "Scan Direta Multi-Página" — hatudu thumbnail kada página
  scan, permite hasai página sala, no butaun "Kompleta & Upload" atu
  kombina + upload.
- JS antigu (single-scan-then-upload) troka ba fluxu foun (loke modal →
  scan loop → kombina → upload).

## Fluxu User (uza sistema)

1. Bá perfil funsionáriu → tab "Dokumentu" → click "Scan Direta" (ba tipu
   dokumentu ne'ebé ita hakarak, ez: BI, Certificadu).
2. **Modal loke** — click **"Scan Página Foun"** (scanner Plustek fisikamente
   scan página ida, thumbnail aparese iha modal).
3. Repete pasu 2 ba página tuir mai (ez: BI iha 2 fatin: oin no kotuk).
4. Se página sala, click "×" iha thumbnail atu hasai.
5. Bainhira ona kompletu, click **"Kompleta & Upload"** — sistema kombina
   hotu-hotu página ba **PDF ida** (browser, uza jsPDF), upload automátiku
   ba sistema RH.

## Pasu instalasaun

### 1) Server-side (Laravel)
Substitui `resources/views/employees/show.blade.php` kompletu.

### 2) Ponte Lokál (computador ho scanner konektadu)
Substitui `scan-bridge/scan_bridge.py` kompletu — **la presiza instala
pakote Python foun** (`Pillow` ona parte husi `pip install` orijinál).

Depois, **para** `scan_bridge.py` ne'ebé hala'o ona (Ctrl+C iha terminal),
hahú fila-fali:
```bash
python scan_bridge.py
```

## Testa

1. Konfirma `scan_bridge.py` hala'o (`http://localhost:5051/status` retorna `{"ok": true}`).
2. Loke perfil funsionáriu → tab Dokumentu → click "Scan Direta" (ez: BI).
3. Modal loke, click "Scan Página Foun" — scanner Plustek fisikamente
   halo scan, thumbnail página 1 aparese.
4. Click "Scan Página Foun" fila-fali — thumbnail página 2 aparese
   (agora iha 2 página iha modal).
5. Click "Kompleta & Upload" — PDF 2-página kria, upload ba sistema,
   modal taka, tab Dokumentu reload hatudu PDF foun.
6. Loke PDF ne'e ("Loke" butaun iha tab Dokumentu) — konfirma 2 página
   hotu-hotu iha PDF, ordem loos.

## Nota

- Se ita hakarak popup TWAIN aparese kada página (atu ajusta rezolusaun/cor
  kada dala), troka `fetch('http://localhost:5051/scan_page')` ba
  `fetch('http://localhost:5051/scan_page?show_ui=1')` iha `show.blade.php`.
- Dimensaun PDF final = A4 portrait, kada imajen automátiku "fit" mantein
  proporsaun orijinál (la distorse).
