import requests
import json

BASE_URL = "http://127.0.0.1:8000/api"
HEADERS  = {"Accept": "application/json", "Content-Type": "application/json"}

GREEN  = "\033[92m"
RED    = "\033[91m"
YELLOW = "\033[93m"
CYAN   = "\033[96m"
RESET  = "\033[0m"
BOLD   = "\033[1m"

token = None


def ok(msg):    print(f"  {GREEN}✓{RESET} {msg}")
def fail(msg):  print(f"  {RED}✗{RESET} {msg}")
def info(msg):  print(f"  {YELLOW}→{RESET} {msg}")
def section(msg): print(f"\n{BOLD}{CYAN}{'─'*50}\n  {msg}\n{'─'*50}{RESET}")


def auth_headers():
    return {**HEADERS, "Authorization": f"Bearer {token}"}


# ─── 1. REGISTRO ────────────────────────────────────────────────────────────

section("1. REGISTRO")

res = requests.post(f"{BASE_URL}/auth/register", headers=HEADERS, json={
    "name":                  "Test User",
    "email":                 "test@universidad.com",
    "password":              "password123",
    "password_confirmation": "password123",
})
info(f"POST /auth/register → {res.status_code}")

if res.status_code == 201 and "token" in res.json():
    token = res.json()["token"]
    ok(f"Usuario registrado. Token recibido: {token[:40]}...")
else:
    fail(f"Respuesta inesperada: {res.text}")


# ─── 2. LOGIN CORRECTO ───────────────────────────────────────────────────────

section("2. LOGIN CON CREDENCIALES CORRECTAS")

res = requests.post(f"{BASE_URL}/auth/login", headers=HEADERS, json={
    "email":    "test@universidad.com",
    "password": "password123",
})
info(f"POST /auth/login → {res.status_code}")

if res.status_code == 200 and "access_token" in res.json():
    token = res.json()["access_token"]
    ttl   = res.json().get("expires_in", "?")
    ok(f"Login exitoso. Token expira en {ttl}s")
    ok(f"Token: {token[:40]}...")
else:
    fail(f"Respuesta inesperada: {res.text}")


# ─── 3. LOGIN INCORRECTO ─────────────────────────────────────────────────────

section("3. LOGIN CON CREDENCIALES INCORRECTAS")

res = requests.post(f"{BASE_URL}/auth/login", headers=HEADERS, json={
    "email":    "test@universidad.com",
    "password": "contraseña_incorrecta",
})
info(f"POST /auth/login (mal password) → {res.status_code}")

if res.status_code == 401:
    ok(f"Acceso denegado correctamente: {res.json()['message']}")
else:
    fail(f"Debería devolver 401, recibió {res.status_code}")


# ─── 4. ACCESO SIN TOKEN ─────────────────────────────────────────────────────

section("4. ACCESO A RUTA PROTEGIDA SIN TOKEN")

res = requests.get(f"{BASE_URL}/estudiantes", headers=HEADERS)
info(f"GET /estudiantes (sin token) → {res.status_code}")

if res.status_code == 401:
    ok("Acceso denegado correctamente sin token")
else:
    fail(f"Debería devolver 401, recibió {res.status_code}: {res.text}")


# ─── 5. ACCESO CON TOKEN VÁLIDO ──────────────────────────────────────────────

section("5. ACCESO A RUTA PROTEGIDA CON TOKEN VÁLIDO")

res = requests.get(f"{BASE_URL}/estudiantes", headers=auth_headers())
info(f"GET /estudiantes (con token) → {res.status_code}")

if res.status_code == 200:
    data = res.json()
    ok(f"Acceso concedido. {len(data)} estudiantes obtenidos")
else:
    fail(f"Debería devolver 200, recibió {res.status_code}: {res.text}")


# ─── 6. ACCESO CON TOKEN FALSO ───────────────────────────────────────────────

section("6. ACCESO CON TOKEN MANIPULADO / FALSO")

fake_headers = {**HEADERS, "Authorization": "Bearer token.falso.manipulado"}
res = requests.get(f"{BASE_URL}/estudiantes", headers=fake_headers)
info(f"GET /estudiantes (token falso) → {res.status_code}")

if res.status_code == 401:
    ok("Token inválido rechazado correctamente")
else:
    fail(f"Debería devolver 401, recibió {res.status_code}")


# ─── 7. ME ───────────────────────────────────────────────────────────────────

section("7. OBTENER USUARIO AUTENTICADO (/auth/me)")

res = requests.get(f"{BASE_URL}/auth/me", headers=auth_headers())
info(f"GET /auth/me → {res.status_code}")

if res.status_code == 200:
    user = res.json()
    ok(f"Usuario: {user.get('name')} <{user.get('email')}>")
else:
    fail(f"Respuesta inesperada: {res.text}")


# ─── 8. REFRESH ──────────────────────────────────────────────────────────────

section("8. REFRESH DEL TOKEN")

res = requests.post(f"{BASE_URL}/auth/refresh", headers=auth_headers())
info(f"POST /auth/refresh → {res.status_code}")

if res.status_code == 200 and "access_token" in res.json():
    new_token = res.json()["access_token"]
    ok(f"Token renovado: {new_token[:40]}...")
    token = new_token
else:
    fail(f"Respuesta inesperada: {res.text}")


# ─── 9. LOGOUT ───────────────────────────────────────────────────────────────

section("9. LOGOUT")

res = requests.post(f"{BASE_URL}/auth/logout", headers=auth_headers())
info(f"POST /auth/logout → {res.status_code}")

if res.status_code == 200:
    ok(f"{res.json()['message']}")
else:
    fail(f"Respuesta inesperada: {res.text}")


# ─── 10. USO DEL TOKEN TRAS LOGOUT ──────────────────────────────────────────

section("10. ACCESO CON TOKEN INVALIDADO (POST LOGOUT)")

res = requests.get(f"{BASE_URL}/estudiantes", headers=auth_headers())
info(f"GET /estudiantes (token post-logout) → {res.status_code}")

if res.status_code == 401:
    ok("Token invalidado correctamente tras logout")
else:
    fail(f"Debería devolver 401, recibió {res.status_code}")


print(f"\n{BOLD}{'═'*50}\n  Pruebas completadas\n{'═'*50}{RESET}\n")
