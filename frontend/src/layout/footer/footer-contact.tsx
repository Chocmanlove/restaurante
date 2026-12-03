import { getLocalInfo } from "@/core/services/local-info.service";

export async function FooterContact() {
  const { direccion, telefono } = await getLocalInfo();

  return (
    <>
      {direccion ? <p>{direccion}</p> : null}
      {telefono ? <p>{telefono}</p> : null}
    </>
  );
}
