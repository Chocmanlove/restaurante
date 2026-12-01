const tones = {
  error: "border-destructive bg-white text-destructive",
  info: "border-amarillo bg-[#fff1cc] text-cafe",
  success: "border-huacatay bg-white text-huacatay",
} as const;

interface NoticeProps {
  tone?: keyof typeof tones;
  children: React.ReactNode;
}

export function Notice({ tone = "info", children }: NoticeProps) {
  return (
    <p role={tone === "error" ? "alert" : "status"} className={`rounded-2xl border-2 px-5 py-3 ${tones[tone]}`}>
      {children}
    </p>
  );
}
