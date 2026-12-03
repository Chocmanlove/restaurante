"use client";

import { CircleCheck } from "lucide-react";
import { useEffect, useRef } from "react";
import { Button } from "@/components/ui/button";
import { siteConfig } from "@/core/config/site.config";
import { LogoMark } from "@/shared/components/logo";

interface ApplicationSentDialogProps {
  applicant: string | null;
  onClose: () => void;
}

/** `<dialog>` nativo: atrapa el foco y se cierra con Escape sin librerías. */
export function ApplicationSentDialog({ applicant, onClose }: ApplicationSentDialogProps) {
  const dialog = useRef<HTMLDialogElement>(null);

  useEffect(() => {
    if (applicant !== null) dialog.current?.showModal();
    else dialog.current?.close();
  }, [applicant]);

  return (
    <dialog
      ref={dialog}
      onClose={onClose}
      aria-labelledby="postulacion-enviada"
      className="m-auto w-[min(28rem,92vw)] rounded-[2rem] bg-white p-8 text-center text-cafe shadow-2xl backdrop:bg-cafe/70"
    >
      <div className="flex flex-col items-center gap-4">
        <div className="relative">
          <LogoMark className="size-20" />
          <CircleCheck aria-hidden="true" className="absolute -right-2 -bottom-1 size-8 rounded-full bg-white text-huacatay" />
        </div>
        <h2 id="postulacion-enviada" className="text-2xl">Postulación enviada</h2>
        <p>
          Estimado(a) {applicant}, hemos recibido sus datos y su currículum.
        </p>
        <p className="text-base">
          El equipo de {siteConfig.name} revisará su perfil y, de avanzar en el proceso, se comunicará con usted al teléfono registrado.
        </p>
        <Button type="button" size="lg" onClick={onClose}>Entendido</Button>
      </div>
    </dialog>
  );
}
