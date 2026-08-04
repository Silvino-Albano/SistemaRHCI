"""
scan_bridge.py — Ponte lokál entre scanner (TWAIN) no sistema RH web-based.

INSTALASAUN (halo iha computador ne'ebé KONEKTA DIRETAMENTE ho scanner):
    pip install flask flask-cors twain img2pdf pillow

HALO:
    python scan_bridge.py

Sei hola servidor lokál iha http://localhost:5051 — DEIXA JANELA TERMINAL
IDA-NE'E HELA LOKE bainhira ita hakarak scan (minimiza deit, la taka).

NOTA IMPORTANTE:
- Mesak funciona iha WINDOWS.
- Konfirma driver TWAIN Plustek/Fujitsu instaladu ona (software fabrikante
  normalmente instala driver TWAIN automátiku).
- Se iha scanner liu ida konektadu, sistema hili source DEFAULT — se
  presiza hili manual, aumenta "?show_ui=1" ba URL scan (haree iha rohan).
"""

from flask import Flask, send_file, jsonify, request
from flask_cors import CORS
import twain
import tempfile
import os
import time

app = Flask(__name__)

# Troka "http://localhost:8000" ba enderesu REAL sistema RH ita-nian
CORS(app, origins=["http://localhost:8000", "http://127.0.0.1:8000"])


@app.route('/scan', methods=['GET'])
def scan():
    show_ui = request.args.get('show_ui', '0') == '1'

    sm = None
    ss = None

    try:
        sm = twain.SourceManager(0)
        ss = sm.OpenSource()  # se show_ui la seta, hili source default automátiku

        if ss is None:
            return jsonify({'error': 'Laiha scanner hetan. Konfirma driver TWAIN instaladu no scanner konekta.'}), 404

        # RequestAcquire(ShowUI, ModalUI) — 0,0 = scan silensiozu (background)
        ss.RequestAcquire(1 if show_ui else 0, 0)

        timestamp = int(time.time())
        temp_dir = tempfile.gettempdir()
        bmp_path = os.path.join(temp_dir, f"scan_{timestamp}.bmp")
        pdf_path = os.path.join(temp_dir, f"scan_{timestamp}.pdf")

        rv = ss.XferImageNatively()
        if not rv:
            return jsonify({'error': 'Scan kanseladu ka la konsege kaptura imajen.'}), 500

        (handle, more) = rv
        twain.DIBToBMFile(handle, bmp_path)

        import img2pdf
        with open(pdf_path, "wb") as f:
            f.write(img2pdf.convert(bmp_path))

        os.remove(bmp_path)

        return send_file(pdf_path, mimetype='application/pdf', as_attachment=True, download_name='scan.pdf')

    except Exception as e:
        return jsonify({'error': str(e)}), 500

    finally:
        try:
            if ss:
                ss.destroy()
            if sm:
                sm.destroy()
        except Exception:
            pass


@app.route('/scan_page', methods=['GET'])
def scan_page():
    """
    Scan IDA página deit, retorna IMAJEN PNG (la'ós PDF diretu) — uza husi
    frontend JS atu kombina VÁRIU página ba PDF ida (multi-página), liu
    jsPDF iha browser. La'ós troka /scan (ne'ebé hela ba single-page rápidu).
    """
    show_ui = request.args.get('show_ui', '0') == '1'

    sm = None
    ss = None

    try:
        sm = twain.SourceManager(0)
        ss = sm.OpenSource()

        if ss is None:
            return jsonify({'error': 'Laiha scanner hetan. Konfirma driver TWAIN instaladu no scanner konekta.'}), 404

        ss.RequestAcquire(1 if show_ui else 0, 0)

        rv = ss.XferImageNatively()
        if not rv:
            return jsonify({'error': 'Scan kanseladu ka la konsege kaptura imajen.'}), 500

        (handle, more) = rv

        timestamp = int(time.time() * 1000)
        temp_dir = tempfile.gettempdir()
        bmp_path = os.path.join(temp_dir, f"scan_page_{timestamp}.bmp")
        png_path = os.path.join(temp_dir, f"scan_page_{timestamp}.png")

        twain.DIBToBMFile(handle, bmp_path)

        from PIL import Image
        img = Image.open(bmp_path)
        img.save(png_path, 'PNG')

        os.remove(bmp_path)

        return send_file(png_path, mimetype='image/png', as_attachment=False, download_name='page.png')

    except Exception as e:
        return jsonify({'error': str(e)}), 500

    finally:
        try:
            if ss:
                ss.destroy()
            if sm:
                sm.destroy()
        except Exception:
            pass


@app.route('/status', methods=['GET'])
def status():
    """ Endpoint simples ba JS konfirma se ponte lokál ne'e hala'o. """
    return jsonify({'ok': True, 'message': "Scan bridge (TWAIN) hala'o."})


@app.route('/sources', methods=['GET'])
def list_sources():
    """ Debug — lista scanner/source TWAIN ne'ebé Windows rekonhese. """
    try:
        sm = twain.SourceManager(0)
        sources = sm.GetSourceList()
        sm.destroy()
        return jsonify({'sources': sources})
    except Exception as e:
        return jsonify({'error': str(e)}), 500


if __name__ == '__main__':
    print("=" * 60)
    print("  Scan Bridge (TWAIN) — sistema RH Conselho de Imprensa")
    print("  Servidor hala'o iha http://localhost:5051")
    print("  DEIXA JANELA IDA-NE'E LOKE bainhira uza scan.")
    print("=" * 60)
    app.run(port=5051, debug=False)
