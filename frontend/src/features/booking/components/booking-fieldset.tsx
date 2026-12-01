export function BookingFieldset({ legend, children }: { legend: string; children: React.ReactNode }) {
  return (
    <fieldset className="flex flex-col gap-4 rounded-3xl bg-white shadow-suave p-6">
      <legend className="px-2 font-titulo text-2xl font-bold">{legend}</legend>
      {children}
    </fieldset>
  );
}
