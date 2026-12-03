import type { Count } from "../models/report.model";

interface ChartCardProps {
  title: string;
  data: Count[];
  unit: string;
  wide?: boolean;
  children: React.ReactNode;
}

export function ChartCard({ title, data, unit, wide = false, children }: ChartCardProps) {
  return (
    <figure className={`flex break-inside-avoid flex-col gap-4 rounded-2xl bg-white p-5 shadow-suave ${wide ? "col-span-full" : ""}`}>
      <figcaption className="font-bold">{title}</figcaption>
      {children}
      <details className="text-sm print:hidden">
        <summary className="cursor-pointer">Ver como tabla</summary>
        <table className="mt-2 w-full text-left">
          <thead>
            <tr><th scope="col">Concepto</th><th scope="col">{unit}</th></tr>
          </thead>
          <tbody>
            {data.map((item) => <tr key={item.etiqueta} className="border-t"><td>{item.etiqueta}</td><td>{item.valor}</td></tr>)}
          </tbody>
        </table>
      </details>
    </figure>
  );
}
