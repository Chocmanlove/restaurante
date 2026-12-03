export interface Stat {
  label: string;
  value: string | number;
}

export function StatTiles({ stats }: { stats: Stat[] }) {
  return (
    <dl className="grid grid-cols-[repeat(auto-fit,minmax(11rem,1fr))] gap-4">
      {stats.map((stat) => (
        <div key={stat.label} className="flex break-inside-avoid flex-col justify-between gap-2 rounded-2xl bg-white p-5 shadow-suave">
          <dt className="text-sm">{stat.label}</dt>
          <dd className="font-titulo text-2xl font-bold whitespace-nowrap text-aji">{stat.value}</dd>
        </div>
      ))}
    </dl>
  );
}
