"use client";

import { useEffect } from "react";
import { useRouter } from "next/navigation";
import { siteConfig } from "@/core/config/site.config";

export default function Page() {
  const router = useRouter();

  useEffect(() => {
    router.replace(siteConfig.routes.admin);
  }, [router]);

  return <p className="min-h-screen px-[6%] py-16">Redirigiendo…</p>;
}
