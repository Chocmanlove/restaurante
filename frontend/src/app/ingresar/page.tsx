import type { Metadata } from "next";
import { Suspense } from "react";
import { SignInPage } from "@/features/auth/pages/sign-in-page";

export const metadata: Metadata = {
  title: "Iniciar sesión",
  description: "Ingresa o crea tu cuenta para reservar una mesa en Rincón Criollo.",
};

export default function Page() {
  return (
    <Suspense fallback={<p className="min-h-screen px-[6%] py-16">Cargando…</p>}>
      <SignInPage />
    </Suspense>
  );
}
