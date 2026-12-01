import { FileUp } from "lucide-react";
import type { UseFormRegisterReturn } from "react-hook-form";

interface FilePickerProps {
  fileName: string | undefined;
  error?: string;
  registration: UseFormRegisterReturn;
}

export function FilePicker({ fileName, error, registration }: FilePickerProps) {
  return (
    <div className="flex flex-col gap-2">
      <span id="cv-titulo" className="text-base font-bold">
        Subir CV
      </span>
      <label className="flex min-h-11 cursor-pointer items-center gap-3 rounded-xl border-2 border-dashed border-input bg-crema px-4 py-2 text-base focus-within:border-aji hover:border-aji">
        <FileUp aria-hidden="true" className="shrink-0 text-aji" />
        <span className="break-all">{fileName ?? "Elegir PDF o Word (máximo 5 MB)"}</span>
        <input
          type="file"
          accept=".pdf,.doc,.docx"
          className="sr-only"
          aria-labelledby="cv-titulo"
          aria-invalid={Boolean(error)}
          aria-describedby={error ? "cv-error" : undefined}
          {...registration}
        />
      </label>
      {error ? (
        <p id="cv-error" className="text-base text-destructive">
          {error}
        </p>
      ) : null}
    </div>
  );
}
