"use client";

import Link from "next/link";
import { useRouter, useSearchParams } from "next/navigation";
import { siteConfig } from "@/core/config/site.config";
import { PageSection } from "@/shared/components/page-section";
import { AuthForm } from "../components/auth-form";
import { signInSchema, signUpSchema } from "../models/auth.schema";
import { authenticate } from "../services/auth.service";

export function SignInPage() {
  const router = useRouter();
  const returnTo = useSearchParams().get("volver");

  async function enter(path: "/sesion" | "/registro", values: unknown): Promise<void> {
    router.push(await authenticate(path, values, returnTo));
  }

  return (
    <PageSection title="Tu cuenta" wide>
      <p>Para reservar necesitas una cuenta.</p>
      <div className="flex flex-wrap items-start gap-8">
        <AuthForm
          title="Iniciar sesión"
          schema={signInSchema}
          submitLabel="Ingresar"
          onSubmit={(values) => enter("/sesion", values)}
          fields={[
            { name: "correo", label: "Correo", type: "email", autoComplete: "email" },
            { name: "contrasena", label: "Contraseña", type: "password", autoComplete: "current-password" },
          ]}
        >
          <Link href={siteConfig.routes.recover} className="py-2 text-aji underline">
            Olvidé mi contraseña
          </Link>
        </AuthForm>
        <AuthForm
          title="Crear cuenta"
          schema={signUpSchema}
          submitLabel="Registrarme"
          onSubmit={(values) => enter("/registro", values)}
          fields={[
            { name: "nombre", label: "Nombre completo", type: "text", autoComplete: "name" },
            { name: "correo", label: "Correo para tu cuenta", type: "email", autoComplete: "email" },
            { name: "celular", label: "Celular", type: "tel", autoComplete: "tel" },
            { name: "contrasena", label: "Crea una contraseña", type: "password", autoComplete: "new-password" },
            { name: "contrasena_confirmation", label: "Repite la contraseña", type: "password", autoComplete: "new-password" },
          ]}
        />
      </div>
    </PageSection>
  );
}
