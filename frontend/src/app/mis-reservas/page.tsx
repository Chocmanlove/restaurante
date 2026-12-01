import type { Metadata } from "next";
import { Suspense } from "react";
import { MyBookingsPage } from "@/features/booking/pages/my-bookings-page";
import { RequireRole } from "@/shared/components/require-role";

export const metadata: Metadata = { title: "Mis reservas", robots: { index: false } };

export default function Page() {
  return (
    <Suspense fallback={<p className="min-h-screen px-[6%] py-16">Cargando…</p>}>
      <RequireRole roles={["cliente"]}>
        <MyBookingsPage />
      </RequireRole>
    </Suspense>
  );
}
