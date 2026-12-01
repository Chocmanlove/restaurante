export class ApiError extends Error {
  constructor(
    readonly code: string,
    message: string,
    readonly status: number,
    readonly fields: Record<string, string[]> = {},
  ) {
    super(message);
  }
}

export function errorMessage(error: unknown): string {
  if (!(error instanceof ApiError)) {
    return "No pudimos conectar con el servidor. Inténtalo de nuevo.";
  }

  const details = Object.values(error.fields).flat();

  return details.length > 0 ? details.join(" ") : error.message;
}
