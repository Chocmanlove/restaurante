import { redirect } from "next/navigation";
import { siteConfig } from "@/core/config/site.config";

export default function Page() {
  redirect(siteConfig.routes.admin);
}
