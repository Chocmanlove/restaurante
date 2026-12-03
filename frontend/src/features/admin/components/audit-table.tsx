import type { AuditRecord } from "../models/audit.model";

const formatDate = (value: string) => `${value.slice(0, 10).split("-").reverse().join("/")} ${value.slice(11)}`;

export function AuditTable({ records }: { records: AuditRecord[] }) {
  return (
    <div className="overflow-x-auto rounded-2xl bg-white shadow-suave">
      <table className="w-full text-left text-base">
        <thead className="border-b bg-arena">
          <tr>{["Fecha y hora", "Usuario", "Rol", "Acción", "Sobre", "Resultado", "Detalle"].map((h) => <th key={h} scope="col" className="px-4 py-3">{h}</th>)}</tr>
        </thead>
        <tbody>
          {records.map((record) => (
            <tr key={record.uuid} className="border-b align-top last:border-0">
              <td className="px-4 py-3 whitespace-nowrap">{formatDate(record.fecha)}</td>
              <td className="px-4 py-3">
                <strong className="block">{record.usuario ?? "Visitante"}</strong>
                <span className="text-sm">{record.correo}</span>
              </td>
              <td className="px-4 py-3 capitalize">{record.rol ?? "—"}</td>
              <td className="px-4 py-3">{record.accion}</td>
              <td className="px-4 py-3">{record.referencia ?? "—"}</td>
              <td className="px-4 py-3">
                <span className={`rounded-full px-3 py-1 text-sm font-bold ${record.exitosa ? "bg-huacatay text-crema" : "bg-aji text-crema"}`}>
                  {record.exitosa ? "Correcto" : "Rechazado"}
                </span>
              </td>
              <td className="px-4 py-3 text-sm">
                {record.detalle ? (
                  <details>
                    <summary className="cursor-pointer">Ver</summary>
                    <dl className="mt-2 max-w-xs">
                      {Object.entries(record.detalle).map(([key, value]) => (
                        <div key={key} className="flex gap-1 break-all">
                          <dt className="font-bold">{key}:</dt>
                          <dd>{typeof value === "object" ? JSON.stringify(value) : String(value)}</dd>
                        </div>
                      ))}
                    </dl>
                    <p className="mt-1">IP: {record.ip}</p>
                  </details>
                ) : "—"}
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
