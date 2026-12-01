import { Footer } from "@/layout/footer/footer";
import { Header } from "@/layout/header/header";

export function MainLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <Header />
      <main>{children}</main>
      <Footer />
    </>
  );
}
