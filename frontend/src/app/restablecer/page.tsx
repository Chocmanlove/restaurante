import type { Metadata } from "next";
import { Suspense } from "react";
import { ResetPage } from "@/features/auth/pages/reset-page";

export const metadata: Metadata = { title: "Nueva contraseña", robots: { index: false } };

export default function Page() {
  return (
    <Suspense fallback={<p className="min-h-screen px-[6%] py-16">Cargando…</p>}>
      <ResetPage />
    </Suspense>
  );
}
