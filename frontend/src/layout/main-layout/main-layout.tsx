import { Footer } from "@/layout/footer/footer";
import { Header } from "@/layout/header/header";
import { PublicOnly } from "./public-only";

export function MainLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <PublicOnly>
        <Header />
      </PublicOnly>
      <main>{children}</main>
      <PublicOnly>
        <Footer />
      </PublicOnly>
    </>
  );
}
