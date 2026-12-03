"use client";

import { useState } from "react";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";

interface ImageUploadProps {
  path: string;
  image: string | null;
  name: string;
  onDone: () => void;
}

export function ImageUpload({ path, image, name, onDone }: ImageUploadProps) {
  const [error, setError] = useState<string | null>(null);
  const [sending, setSending] = useState(false);

  async function upload(file: File): Promise<void> {
    const body = new FormData();
    body.append("imagen", file);
    setError(null);
    setSending(true);
    try {
      await apiRequest(path, { method: "POST", body });
      onDone();
    } catch (cause) {
      setError(errorMessage(cause));
    } finally {
      setSending(false);
    }
  }

  return (
    <div className="flex items-center gap-3">
      {image ? (
        // eslint-disable-next-line @next/next/no-img-element -- la sirve la API
        <img src={image} alt="" width={56} height={56} className="size-14 rounded-xl object-cover" />
      ) : (
        <span className="flex size-14 items-center justify-center rounded-xl bg-arena text-xs">Sin foto</span>
      )}
      <label className="cursor-pointer text-sm font-bold text-aji underline underline-offset-4">
        {sending ? "Subiendo…" : "Cambiar foto"}
        <input
          type="file"
          accept="image/jpeg,image/png,image/webp"
          aria-label={`Cambiar foto de ${name}`}
          className="sr-only"
          onChange={(event) => {
            const file = event.target.files?.[0];
            if (file) void upload(file);
            event.target.value = "";
          }}
        />
      </label>
      {error ? <span role="alert" className="text-sm text-aji">{error}</span> : null}
    </div>
  );
}
