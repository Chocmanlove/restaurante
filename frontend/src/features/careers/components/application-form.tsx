"use client";

import { zodResolver } from "@hookform/resolvers/zod";
import { useState } from "react";
import { useForm, useWatch } from "react-hook-form";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { errorMessage } from "@/core/api/api-error";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { applicationSchema, type Application } from "../models/application.schema";
import { sendApplication } from "../services/application.service";
import { ApplicationSentDialog } from "./application-sent-dialog";
import { FilePicker } from "./file-picker";

export function ApplicationForm() {
  const [applicant, setApplicant] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const { register, handleSubmit, reset, control, formState } = useForm<Application>({
    resolver: zodResolver(applicationSchema),
    defaultValues: { nombre: "", apellido: "", telefono: "", mensaje: "" },
  });
  const { errors, isSubmitting } = formState;
  const files = useWatch({ control, name: "cv" });

  const submit = handleSubmit(async (values) => {
    setError(null);
    try {
      await sendApplication(values);
      reset();
      setApplicant(`${values.nombre} ${values.apellido}`);
    } catch (cause) {
      setError(errorMessage(cause));
    }
  });

  return (
    <form onSubmit={submit} noValidate className="flex flex-col gap-5 rounded-[2rem] bg-white p-7 shadow-suave md:p-10">
      <div className="grid grid-cols-[repeat(auto-fit,minmax(14rem,1fr))] gap-5">
        <Field label="Nombre" error={errors.nombre?.message}>
          {(a11y) => <Input {...a11y} autoComplete="given-name" {...register("nombre")} />}
        </Field>
        <Field label="Apellido" error={errors.apellido?.message}>
          {(a11y) => <Input {...a11y} autoComplete="family-name" {...register("apellido")} />}
        </Field>
        <Field label="Número de teléfono" error={errors.telefono?.message}>
          {(a11y) => <Input {...a11y} type="tel" autoComplete="tel" {...register("telefono")} />}
        </Field>
        <FilePicker fileName={files?.[0]?.name} error={errors.cv?.message} registration={register("cv")} />
      </div>
      <Field label="Cuéntanos más de ti" error={errors.mensaje?.message}>
        {(a11y) => <Textarea {...a11y} rows={5} {...register("mensaje")} />}
      </Field>
      <p className="text-base text-muted-foreground">
        Usaremos tus datos y tu CV solo para evaluar tu postulación.
      </p>
      {error ? <Notice tone="error">{error}</Notice> : null}
      <div>
        <Button type="submit" size="lg" disabled={isSubmitting}>
          {isSubmitting ? "Enviando…" : "Enviar"}
        </Button>
      </div>
      <ApplicationSentDialog applicant={applicant} onClose={() => setApplicant(null)} />
    </form>
  );
}
