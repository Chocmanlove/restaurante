import type { Metadata } from "next";
import { AdminPage } from "@/features/admin/pages/admin-page";
import { RequireRole } from "@/shared/components/require-role";

export const metadata: Metadata = { title: "Administración", robots: { index: false } };

export default function Page() {
  return (
    <RequireRole roles={["administrador"]}>
      <AdminPage />
    </RequireRole>
  );
}
