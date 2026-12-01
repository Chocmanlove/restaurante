"use client";

import { usePathname, useRouter } from "next/navigation";
import { useEffect } from "react";
import { siteConfig } from "@/core/config/site.config";
import { useSession } from "../hooks/use-session";
import type { Role } from "../models/user.model";

interface RequireRoleProps {
  roles: Role[];
  children: React.ReactNode;
}

/** Guía de navegación; los permisos reales los aplica la API. */
export function RequireRole({ roles, children }: RequireRoleProps) {
  const session = useSession();
  const pathname = usePathname();
  const router = useRouter();

  useEffect(() => {
    if (session === null) {
      router.replace(`${siteConfig.routes.signIn}?volver=${encodeURIComponent(pathname)}`);
    }
  }, [session, pathname, router]);

  if (!session) return <p className="px-[6%] py-16">Cargando…</p>;

  if (!roles.includes(session.rol)) {
    return <p className="px-[6%] py-16">Tu cuenta no tiene acceso a esta sección.</p>;
  }

  return children;
}
