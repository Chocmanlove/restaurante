import type { Metadata } from "next";
import { PoliciesPage } from "@/features/policies/pages/policies-page";

export const metadata: Metadata = {
  title: "Políticas",
  description: "Condiciones de reserva, pagos, cancelaciones y tratamiento de datos personales.",
};

export default function Page() {
  return <PoliciesPage />;
}
