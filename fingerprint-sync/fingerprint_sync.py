"""
fingerprint_sync.py — Sinkroniza rejistu prezensa husi dispositivu
fingerprint (ZKTeco-compatible, hanesan "Solution X1005") ba sistema RH.

INSTALASAUN:
    pip install pyzk requests

KONFIGURASAUN — troka valór iha okos ne'e:
"""

import json
import os
from datetime import datetime

import requests
from zk import ZK

# =====================================================================
# CONFIGURASAUN — favor troka tuir dispositivu/sistema ita-nian
# =====================================================================
DEVICE_IP = '192.168.1.201'      # IP dispositivu fingerprint (haree iha menu dispositivu nia rasik)
DEVICE_PORT = 4370               # Porta padrão ZK protocol (la muda normalmente)

SISTEMA_RH_URL = 'http://localhost:8000/api/fingerprint/sync'  # troka ba URL sistema RH ita-nian
DEVICE_KEY = 'KOPIA_API_KEY_HUSI_PAJINA_ESTASAUN_SCAN'          # kopia husi /admin/scan-devices

# File lokál atu "lembra" oras últimu sinkroniza (evita duplika rejistu)
LAST_SYNC_FILE = os.path.join(os.path.dirname(__file__), 'last_sync.json')


def load_last_sync():
    if os.path.exists(LAST_SYNC_FILE):
        with open(LAST_SYNC_FILE, 'r') as f:
            data = json.load(f)
            return datetime.fromisoformat(data['last_sync'])
    return datetime(2020, 1, 1)  # default — sinkroniza hotu-hotu istória se primeiru dala


def save_last_sync(timestamp):
    with open(LAST_SYNC_FILE, 'w') as f:
        json.dump({'last_sync': timestamp.isoformat()}, f)


def main():
    print(f"[{datetime.now()}] Konekta ba dispositivu {DEVICE_IP}:{DEVICE_PORT}...")

    zk = ZK(DEVICE_IP, port=DEVICE_PORT, timeout=10, password=0, force_udp=False, ommit_ping=False)
    conn = None

    try:
        conn = zk.connect()
        print("Konektadu! A puxa rejistu prezensa...")

        conn.disable_device()  # evita interferénsia durante download

        attendances = conn.get_attendance()
        last_sync = load_last_sync()

        records = []
        latest_timestamp = last_sync

        for att in attendances:
            if att.timestamp > last_sync:
                records.append({
                    'fingerprint_id': str(att.user_id),
                    'timestamp': att.timestamp.isoformat(),
                })
                if att.timestamp > latest_timestamp:
                    latest_timestamp = att.timestamp

        conn.enable_device()

        print(f"Hetan {len(records)} rejistu foun (husi {len(attendances)} total iha dispositivu).")

        if not records:
            print("Laiha rejistu foun atu sinkroniza.")
            return

        # Haruka ba sistema RH iha "batch" (100 rejistu kada dala, evita request boot liu)
        BATCH_SIZE = 100
        total_inserted = 0

        for i in range(0, len(records), BATCH_SIZE):
            batch = records[i:i + BATCH_SIZE]
            response = requests.post(SISTEMA_RH_URL, json={
                'device_key': DEVICE_KEY,
                'records': batch,
            }, timeout=30)

            if response.ok:
                result = response.json()
                total_inserted += result.get('inserted', 0)
                print(f"  Batch {i // BATCH_SIZE + 1}: {result.get('inserted', 0)} inserta, "
                      f"{result.get('skipped_duplicate', 0)} duplikadu, "
                      f"{len(result.get('skipped_no_mapping', []))} la iha mapeamentu")
                if result.get('skipped_no_mapping'):
                    print(f"    ⚠ ID fingerprint la iha mapeamentu: {result['skipped_no_mapping']}")
            else:
                print(f"  ❌ Erru husi servidor: {response.status_code} — {response.text}")

        save_last_sync(latest_timestamp)
        print(f"[{datetime.now()}] Kompletu — {total_inserted} rejistu foun inserta iha sistema RH.")

    except Exception as e:
        print(f"❌ Erru: {e}")
    finally:
        if conn:
            conn.disconnect()


if __name__ == '__main__':
    main()
