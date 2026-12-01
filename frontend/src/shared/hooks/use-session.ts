"use client";

import { useMemo, useSyncExternalStore } from "react";
import { readSession, subscribeToSession } from "@/core/services/session.service";
import type { Session } from "../models/user.model";

/** `undefined` mientras carga en el navegador; `null` si no hay sesión. */
export function useSession(): Session | null | undefined {
  const raw = useSyncExternalStore(subscribeToSession, readSession, () => undefined);

  return useMemo(() => {
    if (raw === undefined) return undefined;

    return raw === null ? null : (JSON.parse(raw) as Session);
  }, [raw]);
}
