# Checklist Antes Deploy Online — Sistema RH Conselho de Imprensa

## 🔴 KRÍTIKU — obrigatóriu antes online

- [ ] **`.env` produsaun**: `APP_DEBUG=false`, `APP_ENV=production`
- [ ] **HTTPS/SSL ativu** (Let's Encrypt grátis ka certificadu husi provedór hosting) — obrigatóriu ba login/2FA/webcam/dadus sensitivu
- [ ] Kopia `app/Http/Controllers/Concerns/HandlesDataTableErrors.php` foun (fixu ona — mesak hatudu detallu erru se `APP_DEBUG=true`)
- [ ] `php artisan config:cache` + `php artisan route:cache` (produsaun performance + evita expoin `.env` liu erru config)
- [ ] Konfirma `APP_KEY` seta (`php artisan key:generate` se seidauk)

## 🟠 ALTU

- [ ] **Backup database automátiku** — `pg_dump` diáriu (cron job ka task scheduler Windows), rai iha fatin **diferente** husi servidor prinsipál
- [ ] **Testa role/permissaun sistemátiku** — login kada role (funcionario, xefe_departamento, diretor, presidente, conselheiro, fiskal_unico, diretor_rh, funcionario_experiente, admin), tenta asesu URL diretamente (copy-paste URL sein click menu) atu konfirma middleware `role:` aplika loos iha rota **hotu-hotu**
- [ ] `config/session.php`: `'secure' => true`, `'http_only' => true`, `'same_site' => 'lax'`
- [ ] `scan_bridge.py` — mesak halo iha computador seguru/dedikadu (la iha network públiku/kompartilhadu)
- [ ] Password database PostgreSQL forte, la default (`postgres`/`postgres`)
- [ ] PostgreSQL **la** exponhe port 5432 diretamente ba internet (mesak asesu husi servidor web nia rasik/VPN)
- [ ] Dizativa ka kria pájina ba `Features::registration()`/`resetPasswords()` iha `config/fortify.php` (se la uza)

## 🟡 MÉDIU

- [ ] Rate limiting adisionál ba export/upload/search (evita spam request)
- [ ] Log rotation — `storage/logs/laravel.log` bele boot liu tempu, konfigura rotate (Laravel default `single` channel — troka ba `daily` iha `config/logging.php`)
- [ ] Firewall/antivírus atualizadu iha servidor
- [ ] Limitasaun tamanhu upload file (`php.ini`: `upload_max_filesize`, `post_max_size`) tuir presiza (PDF max 10MB ita ona seta iha validation)
- [ ] Konfirma `storage/` folder permissaun loos (la `777` — uza permissaun mínimu presiza)

## 🟢 BAIXU (di'ak atu halo, la urjente)

- [ ] Monitorizasaun uptime (ezemplu UptimeRobot grátis) — avizu se sistema "poars"
- [ ] Dokumenta pasu recovery se servidor "crash" (oinsá restore backup)
- [ ] Treinu breve ba user (liuliu admin/DRH) kona-ba seguransa báziku (password forte, la partilha login, log out bainhira remata)

## Testa antes lansa (checklist funcionál)

- [ ] Login + 2FA funciona (hotu-hotu role)
- [ ] Kria/edita/hasai funsionáriu funciona
- [ ] Submete/aprova/rejeita lisensa funciona (verifika balansu kalkula loos)
- [ ] Rejista atividade diária (verifika janela oras/loron funciona)
- [ ] Upload foto/asinatura/dokumentu funciona (testa iha HTTPS!)
- [ ] Export PDF/Excel funciona
- [ ] Audit log rai loos
- [ ] Notifikasaun aparese loos

---

**Rekomendasaun**: halo pasu 🔴 KRÍTIKU + 🟠 ALTU antes deploy, depois monitoriza 1-2 semana antes hare foku ba 🟡/🟢.
