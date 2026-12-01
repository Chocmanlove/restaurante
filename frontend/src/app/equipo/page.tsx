import type { Metadata } from "next";
import { CareersPage } from "@/features/careers/pages/careers-page";

export const metadata: Metadata = {
  title: "Únete al equipo",
  description: "Postula para trabajar en Rincón Criollo: envíanos tus datos y tu CV.",
};

export default function Page() {
  return <CareersPage />;
}
