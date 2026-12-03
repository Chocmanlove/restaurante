import Link from "next/link";
import { apiRequest } from "@/core/api/api-client";
import { siteConfig } from "@/core/config/site.config";
import { clearSession } from "@/core/services/session.service";
import { LogoMark } from "@/shared/components/logo";
import type { DashboardSection } from "../models/sections.config";

interface DashboardSidebarProps {
  brand: string;
  userName: string;
  sections: DashboardSection[];
  current: string;
  onSelect: (id: string) => void;
}

async function signOut(): Promise<void> {
  await apiRequest("/sesion", { method: "DELETE" }).catch(() => undefined);
  clearSession();
  window.location.assign(siteConfig.routes.home);
}

export function DashboardSidebar({ brand, userName, sections, current, onSelect }: DashboardSidebarProps) {
  const groups = [...new Set(sections.map((section) => section.group))];

  return (
    <aside className="print:hidden flex flex-col gap-5 bg-cafe p-4 text-crema lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:shrink-0 lg:overflow-y-auto">
      <div className="flex items-center gap-3">
        <LogoMark />
        <div>
          <p className="font-titulo text-xl font-bold">{brand}</p>
          <p className="text-sm">Panel de {userName}</p>
        </div>
      </div>
      <nav aria-label="Secciones del panel" className="flex flex-wrap gap-4 lg:flex-col">
        {groups.map((group) => (
          <div key={group} className="flex flex-col gap-1">
            <p className="px-3 text-xs font-bold tracking-widest uppercase opacity-70">{group}</p>
            {sections.filter((section) => section.group === group).map((section) => (
              <button
                key={section.id}
                type="button"
                aria-current={section.id === current ? "page" : undefined}
                onClick={() => onSelect(section.id)}
                className="min-h-11 rounded-xl px-3 text-left text-base hover:bg-white/10 aria-[current=page]:bg-crema aria-[current=page]:font-bold aria-[current=page]:text-cafe"
              >
                {section.label}
              </button>
            ))}
          </div>
        ))}
      </nav>
      <div className="flex gap-4 text-base lg:mt-auto lg:flex-col lg:gap-1">
        <Link href="/" className="px-3 py-2 underline underline-offset-4">Ver la web</Link>
        <button type="button" onClick={signOut} className="px-3 py-2 text-left underline underline-offset-4">Salir</button>
      </div>
    </aside>
  );
}
