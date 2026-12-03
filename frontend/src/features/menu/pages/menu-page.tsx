"use client";

import { useApi } from "@/shared/hooks/use-api";
import type { MenuCategory } from "@/shared/models/menu.model";
import { Notice } from "@/shared/components/notice";
import { PageSection } from "@/shared/components/page-section";
import { MenuList } from "../components/menu-list";

export function MenuPage() {
  const { data: categories, error, loading } = useApi<MenuCategory[]>("/carta");

  return (
    <PageSection title="Nuestra carta">
      {loading ? <p className="min-h-screen">Cargando la carta…</p> : null}
      {error ? <Notice tone="error">No pudimos cargar la carta. Inténtalo en unos minutos.</Notice> : null}
      {categories && !error ? <MenuList categories={categories} /> : null}
    </PageSection>
  );
}
