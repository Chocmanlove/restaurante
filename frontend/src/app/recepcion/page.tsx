import type { Metadata } from "next";
import { ReceptionPage } from "@/features/reception/pages/reception-page";
import { RequireRole } from "@/shared/components/require-role";

export const metadata: Metadata = { title: "Recepción", robots: { index: false } };

export default function Page() {
  return (
    <RequireRole roles={["recepcion", "administrador"]}>
      <ReceptionPage />
    </RequireRole>
  );
}
