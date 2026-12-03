"use client";

import { zodResolver } from "@hookform/resolvers/zod";
import { useState } from "react";
import { useForm, type DefaultValues, type FieldValues, type Path, type Resolver } from "react-hook-form";
import type { z } from "zod";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { errorMessage } from "@/core/api/api-error";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { PasswordInput } from "@/shared/components/password-input";

export interface AuthField<T> {
  name: Path<T>;
  label: string;
  type: "text" | "email" | "tel" | "password";
  autoComplete: string;
}

interface AuthFormProps<T extends FieldValues> {
  title: string;
  schema: z.ZodType<T, T>;
  fields: AuthField<T>[];
  submitLabel: string;
  onSubmit: (values: T) => Promise<string | void>;
  children?: React.ReactNode;
}

export function AuthForm<T extends FieldValues>(props: AuthFormProps<T>) {
  const { title, schema, fields, submitLabel, onSubmit, children } = props;
  const [error, setError] = useState<string | null>(null);
  const [success, setSuccess] = useState<string | null>(null);
  const { register, handleSubmit, reset, formState } = useForm<T>({
    resolver: zodResolver(schema) as unknown as Resolver<T>,
    defaultValues: Object.fromEntries(fields.map((f) => [f.name, ""])) as DefaultValues<T>,
  });

  const submit = handleSubmit(async (values) => {
    setError(null);
    try {
      setSuccess((await onSubmit(values)) ?? null);
      reset();
    } catch (cause) {
      setError(errorMessage(cause));
    }
  });

  return (
    <form onSubmit={submit} noValidate className="flex flex-[1_1_20rem] flex-col gap-4 rounded-3xl bg-white shadow-suave p-7">
      <h2 className="text-3xl">{title}</h2>
      {fields.map((field) => (
        <Field key={field.name} label={field.label} error={formState.errors[field.name]?.message as string}>
          {(a11y) =>
            field.type === "password" ? (
              <PasswordInput {...a11y} autoComplete={field.autoComplete} {...register(field.name)} />
            ) : (
              <Input {...a11y} type={field.type} autoComplete={field.autoComplete} {...register(field.name)} />
            )
          }
        </Field>
      ))}
      {error ? <Notice tone="error">{error}</Notice> : null}
      {success ? <Notice tone="success">{success}</Notice> : null}
      <Button type="submit" disabled={formState.isSubmitting}>
        {submitLabel}
      </Button>
      {children}
    </form>
  );
}
