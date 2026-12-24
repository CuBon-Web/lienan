import { localizedText } from "./localizedText";

export function parseLangEntries(value, fallbackCode = "vi") {
  if (Array.isArray(value)) {
    return value
      .filter((item) => item && typeof item === "object")
      .map((item) => ({
        lang_code: item.lang_code || item.langCode || fallbackCode,
        content: item.content == null ? "" : String(item.content),
      }));
  }

  if (value && typeof value === "object" && value.content != null) {
    return [
      {
        lang_code: value.lang_code || value.langCode || fallbackCode,
        content: String(value.content),
      },
    ];
  }

  if (typeof value === "string" && value.trim() !== "") {
    const trimmed = value.trim();
    if (trimmed.startsWith("[") || trimmed.startsWith("{")) {
      try {
        return parseLangEntries(JSON.parse(trimmed), fallbackCode);
      } catch (e) {
        // Keep plain text fallback below.
      }
    }
    return [{ lang_code: fallbackCode, content: value }];
  }

  return [{ lang_code: fallbackCode, content: "" }];
}

export function alignLangEntries(value, languages, fallbackCode = "vi") {
  const entries = parseLangEntries(value, fallbackCode);
  if (!Array.isArray(languages) || !languages.length) {
    return entries.length ? entries : [{ lang_code: fallbackCode, content: "" }];
  }
  const langs = languages;
  const map = {};
  entries.forEach((item) => {
    if (item && item.lang_code) {
      map[item.lang_code] = item.content == null ? "" : item.content;
    }
  });

  return langs.map((lang, index) => {
    const code = lang.code || fallbackCode;
    let content = "";
    if (map[code] != null) {
      content = map[code];
    } else if (index === 0 && entries[0]) {
      content = entries[0].content || "";
    }
    return {
      lang_code: code,
      content: content,
    };
  });
}

export function translationText(value, langCode = "en-US") {
  return localizedText(value, langCode);
}
