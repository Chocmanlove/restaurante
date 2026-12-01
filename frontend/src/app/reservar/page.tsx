import type { Metadata } from "next";
import { BookingPage } from "@/features/booking/pages/booking-page";
import { RequireRole } from "@/shared/components/require-role";

export const metadata: Metadata = { title: "Reservar mesa", robots: { index: false } };

export default function Page() {
  return (
    <RequireRole roles={["cliente"]}>
      <BookingPage />
    </RequireRole>
  );
}
