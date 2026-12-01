"use client";

import { useRouter, useSearchParams } from "next/navigation";
import { apiRequest } from "@/core/api/api-client";
import { siteConfig } from "@/core/config/site.config";
import { PageSection } from "@/shared/components/page-section";
import { AuthForm } from "../components/auth-form";
import { resetSchema } from "../models/auth.schema";

export function ResetPage() {
  const router = useRouter();
  const query = useSearchParams();

  return (
    <PageSection title="Nueva contraseña">
      <AuthForm
        title="Cambia tu contraseña"
        schema={resetSchema}
        submitLabel="Guardar"
        onSubmit={async (values) => {
          await apiRequest("/contrasena/restablecer", {
            method: "POST",
            body: { ...values, correo: query.get("correo"), token: query.get("token") },
          });
          router.push(siteConfig.routes.signIn);
        }}
        fields={[
          { name: "contrasena", label: "Nueva contraseña", type: "password", autoComplete: "new-password" },
          { name: "contrasena_confirmation", label: "Repite la contraseña", type: "password", autoComplete: "new-password" },
        ]}
      />
    </PageSection>
  );
}
