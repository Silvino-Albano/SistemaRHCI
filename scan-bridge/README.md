# Scan Bridge — Instalasaun (TWAIN)

Ida-ne'e mak "ponte" lokál ne'ebé permite botaun "Scan Direta" iha sistema RH
web funciona ho scanner konektadu (Plustek/Fujitsu), uza protokolu **TWAIN**.

## Presiza instala iha KADA COMPUTADOR ne'ebé konekta ho scanner

### 1. Konfirma Python instaladu
```bash
python --version
```
Se laiha, download husi https://www.python.org/downloads/ (marka "Add to PATH" durante instalasaun).

### 2. Instala dependénsia
```bash
pip install flask flask-cors twain img2pdf pillow
```

### 3. Konfirma software/driver TWAIN scanner instaladu
- Instala software ofisiál Plustek (SmartOffice/DocAction) — ida-ne'e mak instala driver TWAIN automátiku
- Konfirma bele scan liu software Plustek nian rasik primeiru (se ida-ne'e la funciona, scan_bridge.py mós la bele funciona)

### 4. Debug — verifika scanner rekonhese husi TWAIN
```bash
python scan_bridge.py
```
Depois, loke browser bá:
```
http://localhost:5051/sources
```
Sei hatudu lista naran scanner (ezemplu `{"sources": ["Plustek SmartOffice PS3060U"]}`). Se lista **mamuk** `[]`, driver TWAIN seidauk instala loos.

### 5. Ajusta `scan_bridge.py`
Loke file `scan_bridge.py`, buka liña:
```python
CORS(app, origins=["http://localhost:8000", "http://127.0.0.1:8000"])
```
Troka `http://localhost:8000` ba enderesu REAL sistema RH ita-nian (ezemplu
`http://192.168.1.10:8000` se access husi rede lokál, ka domain produsaun).

### 6. Halo servidor
```bash
python scan_bridge.py
```
Deixa terminal ida-ne'e **loke** (bele minimiza) — ida-ne'e mak "servisu"
ne'ebé sistema web konsulta bainhira ita click "Scan Direta".

### 7. Testa husi sistema web
Bá perfil funsionáriu → tab "Dokumentu" → click "Scan Direta".

## Se ita hakarak hatudu popup TWAIN (hili source/ajusta konfigurasaun)

Aumenta `?show_ui=1` ba requisição — ida-ne'e presiza troka JS iha
`employees/show.blade.php` ba `fetch('http://localhost:5051/scan?show_ui=1')`
se ita hakarak popup interfase Plustek/TWAIN aparese kada scan (útil bainhira
presiza ajusta rezolusaun/cor kada dokumentu).

## Se ita hakarak ida-ne'e "hahú automátiku" bainhira Windows liga

Kria shortcut ba `scan_bridge.py` iha folder:
```
C:\Users\<naran-user>\AppData\Roaming\Microsoft\Windows\Start Menu\Programs\Startup
```

## Feature FOUN — Scan Multi-Página

Antes, botaun "Scan Direta" mesak scan **1 página** → konverte diretu ba PDF
(`/scan`). Agora, click "Scan Direta" loke **modal** ho opsaun:

- **"Scan Página Foun"** — click kada dala ita hakarak aumenta página foun
  (chama `/scan_page` — endpoint FOUN, retorna imajen PNG deit, la'ós PDF).
  Thumbnail kada página aparese iha modal, ho butaun "×" atu hasai página
  sala.
- **"Kompleta & Upload"** — bainhira ona iha hotu-hotu página ne'ebé ita
  hakarak, click ida-ne'e. Browser (liu jsPDF) **kombina hotu-hotu página
  ba PDF ida** (mantein ordem), depois upload diretu ba sistema RH.

Ida-ne'e útil ba dokumentu barak página (ez: Certificadu Akadémiku ho
anexu, ka Pasaporte ho válias página).

`/scan` (endpoint antigu, single-page) **kontinua funciona** — la hasai,
mesak la uza ona husi botaun default (frontend agora sempre liu
`/scan_page` + kombina client-side).

## Se pakote "twain" la instala loos (Windows/Python version issue)

Pakote `twain` mesak suporta Python 32-bit ka versaun antigu balu iha
computador balu. Se `pip install twain` falha:
1. Konfirma Python 3.11 32-bit (la'ós 64-bit) instaladu — twain DSM dala
   barak mesak funciona ho 32-bit
2. Ka tenta `pip install twain --no-cache-dir`
3. Se kontinua falha, favor fó-hatene mensajen erru exatu, hau ajuda diagnostika

