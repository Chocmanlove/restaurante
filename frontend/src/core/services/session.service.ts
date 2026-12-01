import type { User } from "@/shared/models/user.model";

// Solo guarda nombre y rol para pintar la interfaz; la sesión real es la cookie del servidor.
const KEY = "rc-sesion";
const EVENT = "rc-sesion-cambio";

export function saveSession(user: User): void {
  localStorage.setItem(KEY, JSON.stringify({ nombre: user.nombre, rol: user.rol }));
  window.dispatchEvent(new Event(EVENT));
}

export function clearSession(): void {
  localStorage.removeItem(KEY);
  window.dispatchEvent(new Event(EVENT));
}

export function readSession(): string | null {
  return localStorage.getItem(KEY);
}

export function subscribeToSession(onChange: () => void): () => void {
  window.addEventListener(EVENT, onChange);
  window.addEventListener("storage", onChange);

  return () => {
    window.removeEventListener(EVENT, onChange);
    window.removeEventListener("storage", onChange);
  };
}
