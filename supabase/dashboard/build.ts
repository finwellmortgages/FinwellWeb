/**
 * Builds single-file copies of the Edge Functions for pasting into the
 * Supabase dashboard editor (Edge Functions → Deploy a new function → Via Editor).
 *
 * The dashboard editor can't import from ../_shared, so this joins each function's
 * files in dependency order and removes the import/export lines between them.
 * The code itself is not changed.
 *
 * Run from the Finwellweb folder after any change to supabase/functions:
 *   deno run --allow-read=supabase --allow-write=supabase/dashboard supabase/dashboard/build.ts
 *
 * Never edit the generated files by hand: edit the originals and run this again.
 */

const SRC = "supabase/functions";
const OUT = "supabase/dashboard";

const BUILDS: Record<string, string[]> = {
  "submit-enquiry": [
    "_shared/cors.ts",
    "submit-enquiry/settings.ts",
    "submit-enquiry/validate.ts",
    "submit-enquiry/emails.ts",
    "submit-enquiry/handler.ts",
    "submit-enquiry/index.ts",
  ],
  "google-reviews": [
    "_shared/cors.ts",
    "google-reviews/handler.ts",
    "google-reviews/index.ts",
  ],
};

function strip(source: string, file: string): string {
  let out = source
    // import ... from "./x.ts";  (also multi-line and `import type`)
    .replace(/^import\s[\s\S]*?\sfrom\s+["'][^"']+["'];?[ \t]*\r?\n/gm, "")
    // export { X } from "./x.ts";
    .replace(/^export\s*\{[^}]*\}\s*from\s+["'][^"']+["'];?[ \t]*\r?\n/gm, "")
    // export function / const / interface ... → plain declarations
    .replace(/^export\s+(?=(async\s+)?(function|const|let|interface|type|class)\b)/gm, "");
  if (/^\s*(import|export)\s/m.test(out)) {
    throw new Error(`${file}: an import or export line was left over; update build.ts`);
  }
  out = out.trim();
  return out;
}

for (const [name, files] of Object.entries(BUILDS)) {
  const parts = [
    `// GENERATED FILE: do not edit. Built from supabase/functions/ by supabase/dashboard/build.ts.`,
    `// Paste this whole file into the Supabase dashboard editor for the "${name}" function,`,
    `// deploy it, then turn OFF "Enforce JWT verification" in the function's settings.`,
    `// Secrets are set in the dashboard (Edge Functions → Secrets), never in this file.`,
  ];
  for (const file of files) {
    const source = await Deno.readTextFile(`${SRC}/${file}`);
    parts.push("", `// ───── ${file} ─────`, "", strip(source, file));
  }
  await Deno.writeTextFile(`${OUT}/${name}.ts`, parts.join("\n") + "\n");
  console.log(`wrote ${OUT}/${name}.ts`);
}
