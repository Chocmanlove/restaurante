"use client";

import { useState } from "react";
import { siteConfig } from "@/core/config/site.config";
import { useSession } from "@/shared/hooks/use-session";
import { DashboardSidebar } from "../components/dashboard-sidebar";
import { sections } from "../models/sections.config";

export function AdminPage() {
  const session = useSession();
  const [selected, setSelected] = useState<string | null>(null);
  const allowed = session ? sections.filter((section) => section.roles.includes(session.rol)) : [];
  const current = allowed.find((section) => section.id === selected) ?? allowed[0];

  if (!session || !current) return null;

  return (
    <div className="flex min-h-screen flex-col lg:flex-row print:block print:min-h-0">
      <DashboardSidebar brand={siteConfig.name} userName={session.nombre} sections={allowed} current={current.id} onSelect={setSelected} />
      <div className="flex min-w-0 flex-1 flex-col gap-6 p-5 lg:p-8 print:p-0">
        <header className="print:hidden">
          <p className="text-base">{current.group}</p>
          <h1 className="text-3xl md:text-4xl">{current.label}</h1>
        </header>
        {current.content}
      </div>
    </div>
  );
}
