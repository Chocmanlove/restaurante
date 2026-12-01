interface PageSectionProps {
  title: string;
  wide?: boolean;
  children: React.ReactNode;
}

export function PageSection({ title, wide = false, children }: PageSectionProps) {
  return (
    <div className={`mx-auto flex flex-col gap-6 px-[6%] py-10 ${wide ? "max-w-7xl" : "max-w-4xl"}`}>
      <h1 className="text-4xl md:text-5xl">{title}</h1>
      {children}
    </div>
  );
}
