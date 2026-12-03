"use client";

import { usePathname } from "next/navigation";
import { siteConfig } from "@/core/config/site.config";

/** El panel trae su propia navegación: ahí no van el encabezado ni el pie públicos. */
export function PublicOnly({ children }: { children: React.ReactNode }) {
  return usePathname().startsWith(siteConfig.routes.admin) ? null : children;
}
