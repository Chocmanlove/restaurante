import { Suspense } from "react";
import { Notice } from "@/shared/components/notice";
import { PageSection } from "@/shared/components/page-section";
import { MenuList } from "../components/menu-list";
import { getMenu } from "../services/menu.service";

async function MenuContent() {
  const categories = await getMenu();

  if (categories === null) {
    return <Notice tone="error">No pudimos cargar la carta. Inténtalo en unos minutos.</Notice>;
  }

  return <MenuList categories={categories} />;
}

export function MenuPage() {
  return (
    <PageSection title="Nuestra carta">
      <Suspense fallback={<p className="min-h-screen">Cargando la carta…</p>}>
        <MenuContent />
      </Suspense>
    </PageSection>
  );
}
