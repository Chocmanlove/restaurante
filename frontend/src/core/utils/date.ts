const LIMA = "America/Lima";

/** Fecha `AAAA-MM-DD` en la zona horaria del restaurante. */
export function isoDate(daysFromToday = 0): string {
  const date = new Date(Date.now() + daysFromToday * 86_400_000);

  return new Intl.DateTimeFormat("en-CA", { timeZone: LIMA }).format(date);
}

export function longDate(iso: string): string {
  return new Intl.DateTimeFormat("es-PE", {
    weekday: "long",
    day: "numeric",
    month: "long",
    timeZone: "UTC",
  }).format(new Date(`${iso}T00:00:00Z`));
}
