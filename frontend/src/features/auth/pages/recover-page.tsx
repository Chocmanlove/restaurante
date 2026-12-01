"use client";

import { apiRequest } from "@/core/api/api-client";
import { PageSection } from "@/shared/components/page-section";
import { AuthForm } from "../components/auth-form";
import { recoverSchema } from "../models/auth.schema";

export function RecoverPage() {
  return (
    <PageSection title="Recuperar contraseña">
      <AuthForm
        title="Te enviamos un enlace"
        schema={recoverSchema}
        submitLabel="Enviar enlace"
        onSubmit={async (values) => {
          await apiRequest("/contrasena/recuperar", { method: "POST", body: values });

          return "Si el correo está registrado, recibirás un enlace.";
        }}
        fields={[{ name: "correo", label: "Correo", type: "email", autoComplete: "email" }]}
      />
    </PageSection>
  );
}
