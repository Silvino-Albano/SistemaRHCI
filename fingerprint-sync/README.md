# Fingerprint Sync — Instalasaun

Sinkroniza automátiku rejistu prezensa husi dispositivu fingerprint (ZKTeco-
compatible, hanesan "Solution X1005") ba sistema RH, liu rede/LAN.

## 1. Instala dependénsia (Python)

Halo **iha kualker computador** ne'ebé iha **mesmo rede** (LAN) ho dispositivu
fingerprint — **la presiza** hela iha computador hanesan servidor RH:

```bash
pip install pyzk requests
```

## 2. Halo estasaun iha sistema RH

1. Login nu'udar admin
2. Bá **Administrasaun → Estasaun Scan**
3. Iha "Tipu Estasaun", hili **"Fingerprint (Rede/LAN)"**
4. Hakerek kódigu (ex: `FINGERPRINT-01`), fatin, no **IP Address** dispositivu
5. Click "Kria Estasaun"
6. **Kopia API Key** ne'ebé aparese iha kolona "Konfigurasaun"

## 3. Mapeia funsionáriu ba ID fingerprint

Kada funsionáriu presiza `ID Fingerprint` (número/naran ne'ebé ita seta
bainhira "enroll" dedu iha dispositivu):

1. Bá `/employees/{id}/edit`
2. Iha kampu **"ID Fingerprint"**, hakerek ID enrollment (haree iha software/menu
   dispositivu rasik nian — dala barak número simples: 1, 2, 3...)
3. Rai

**IMPORTANTE**: se funsionáriu la iha mapeamentu ida-ne'e, prezensa nia sei
**la** sinkroniza (sistema "skip" ho avizu — la iha erru, mesak la insere).

## 4. Konfigura `fingerprint_sync.py`

Loke file, troka:
```python
DEVICE_IP = '192.168.1.201'      # IP dispositivu ita-nian
SISTEMA_RH_URL = 'http://localhost:8000/api/fingerprint/sync'  # URL sistema RH ita-nian
DEVICE_KEY = 'kopia-api-key-husi-pajina-estasaun-scan'
```

## 5. Testa manual uluk

```bash
python fingerprint_sync.py
```

Konfirma mensajen `Kompletu — X rejistu foun inserta`.

## 6. Halo automátiku (kada X minutu)

### Windows — Task Scheduler
1. Loke "Task Scheduler"
2. "Create Basic Task" → naran "Fingerprint Sync"
3. Trigger: "Daily", repete kada **15 minutos**
4. Action: "Start a program" → `python.exe` → Arguments: caminho kompletu ba `fingerprint_sync.py`

### Linux/servidor — Cron
```bash
crontab -e
```
Aumenta liña:
```
*/15 * * * * /usr/bin/python3 /caminho/fingerprint_sync.py >> /caminho/sync.log 2>&1
```

## Se "Solution X1005" la funciona ho `pyzk`

Balu klon ZKTeco uza **firmware modificadu** ne'ebé la 100% kompatível ho
`pyzk` (biblioteka open-source). Se hasoru erru konexaun:

1. Konfirma IP loos (`ping 192.168.1.201` husi CMD)
2. Konfirma porta 4370 la bloke (firewall)
3. Testa `pip install pyzk --upgrade` (versaun foun liu)
4. Se kontinua falha, favor fó-hatene mensajen erru exatu, hau ajuda diagnostika
   (karik presiza SDK espesífiku husi fabrikante "Solution")
