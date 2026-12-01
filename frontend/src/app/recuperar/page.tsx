import type { Metadata } from "next";
import { RecoverPage } from "@/features/auth/pages/recover-page";

export const metadata: Metadata = { title: "Recuperar contraseña", robots: { index: false } };

export default function Page() {
  return <RecoverPage />;
}
