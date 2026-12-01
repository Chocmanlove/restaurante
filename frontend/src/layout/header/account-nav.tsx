"use client";

import Link from "next/link";
import { apiRequest } from "@/core/api/api-client";
import { siteConfig } from "@/core/config/site.config";
import { clearSession } from "@/core/services/session.service";
import { ButtonLink } from "@/shared/components/button-link";
import { useSession } from "@/shared/hooks/use-session";
import type { Role } from "@/shared/models/user.model";

const { routes } = siteConfig;

const linksByRole: Record<Role, { label: string; href: string }[]> = {
  cliente: [{ label: "Mis reservas", href: routes.myBookings }],
  recepcion: [{ label: "Recepción", href: routes.reception }],
  administrador: [
    { label: "Recepción", href: routes.reception },
    { label: "Administración", href: routes.admin },
  ],
};

export function AccountNav() {
  const session = useSession();

  async function signOut(): Promise<void> {
    await apiRequest("/sesion", { method: "DELETE" }).catch(() => undefined);
    clearSession();
    // Recarga completa: descarta las pantallas que Next conserva en memoria.
    window.location.assign(routes.home);
  }

  const links = session ? linksByRole[session.rol] : [{ label: "Iniciar sesión", href: routes.signIn }];

  return (
    <>
      {links.map((link) => (
        <Link key={link.href} href={link.href} className="rounded-full px-4 py-3 text-left hover:bg-arena">
          {link.label}
        </Link>
      ))}
      {session ? (
        <button type="button" onClick={signOut} className="rounded-full px-4 py-3 text-left hover:bg-arena">
          Salir
        </button>
      ) : null}
      {!session || session.rol === "cliente" ? (
        <ButtonLink href={routes.booking}>Reservar mesa</ButtonLink>
      ) : null}
    </>
  );
}
