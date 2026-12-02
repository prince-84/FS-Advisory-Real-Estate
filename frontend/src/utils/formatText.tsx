import React from 'react';

interface FormattedTextProps {
  text?: string;
  defaultColor?: string;
  highlightColor?: string;
  className?: string;
  as?: React.ElementType;
}

/**
 * Detects the block heading/container tag from CMS HTML string
 * (e.g. <h1>, <h2>, <h3>, <h4>, <h5>, <h6>, <p>, <blockquote>)
 * Returns the detected tag as a lowercase React element type, or the fallback.
 */
export function detectHeadingTag(
  rawText?: string,
  fallback: React.ElementType = 'h1'
): React.ElementType {
  if (!rawText) return fallback;
  const match = rawText.trim().match(/^(&lt;|<)(h[1-6]|p|blockquote|div)\b/i);
  if (match && match[2]) {
    return match[2].toLowerCase() as React.ElementType;
  }
  return fallback;
}

/**
 * Strips empty tags and unwanted outer container tags like <h3>, <p>, <div>, etc.
 */
function cleanTags(str: string): string {
  if (!str) return '';
  return str
    // Convert entity tags (&lt;h3&gt; -> <h3>, &nbsp; -> space)
    .replace(/&lt;/gi, '<')
    .replace(/&gt;/gi, '>')
    .replace(/&nbsp;/gi, ' ')
    // Replace closing block tags with space/newline so words don't stick together
    .replace(/<\/(h[1-6]|p|div|section)>/gi, ' ')
    // Strip container block tags produced by WYSIWYG editors (H1-H6, p, div, section)
    .replace(/<(h[1-6]|p|div|section)[^>]*>/gi, '')
    // Clean empty inline tags
    .replace(/<color[^>]*>\s*<\/color>/gi, '')
    .replace(/\[color[^\]]*\]\s*\[\/color\]/gi, '')
    .replace(/<gold>\s*<\/gold>/gi, '')
    .replace(/\[gold\]\s*\[\/gold\]/gi, '')
    .replace(/<b>\s*<\/b>/gi, '')
    .replace(/<i>\s*<\/i>/gi, '')
    .replace(/<strong>\s*<\/strong>/gi, '')
    .replace(/<em>\s*<\/em>/gi, '')
    .replace(/<u>\s*<\/u>/gi, '');
}

/**
 * Parses CMS rich text containing tags case-insensitively:
 * - <gold>Text</gold> or [gold]Text[/gold] -> Golden Highlight
 * - <color code="#HEX">Text</color> or [color=#HEX]Text[/color] -> Custom Color
 * - <b>Text</b> or [b]Text[/b] or <strong>Text</strong> -> Bold
 * - <i>Text</i> or [i]Text[/i] or <em>Text</em> -> Italic
 * - <u>Text</u> -> Underline
 * - \n or <br/> -> Line break (block)
 */
export function FormattedText({
  text,
  defaultColor,
  highlightColor = '#C5A47E',
  className = '',
  as: Component = 'span',
}: FormattedTextProps) {
  if (!text) return null;

  // Clean empty tags and outer block tags first
  let cleaned = cleanTags(text);
  if (!cleaned.trim()) return null;

  // Normalize all tag variations (case-insensitive, single/double quotes, BBCode, HTML)
  let normalized = cleaned
    .replace(/\[gold\](.*?)\[\/gold\]/gi, '<gold>$1</gold>')
    .replace(/\[color=["']?(.*?)["']?\](.*?)\[\/color\]/gi, '<color code="$1">$2</color>')
    .replace(/<color\s+code=["']?(.*?)["']?\s*>(.*?)<\/color>/gi, '<color code="$1">$2</color>')
    // Normalize HTML inline styles from Summernote: <span style="...color: #BFA16A...">
    .replace(/<span\s+style=["'][^"']*color:\s*([^;'"\s]+)[^"']*["']\s*>(.*?)<\/span>/gi, '<color code="$1">$2</color>')
    .replace(/<font\s+color=["']?(.*?)["']?\s*>(.*?)<\/font>/gi, '<color code="$1">$2</color>')
    .replace(/\[b\](.*?)\[\/b\]/gi, '<b>$1</b>')
    .replace(/<strong>(.*?)<\/strong>/gi, '<b>$1</b>')
    .replace(/\[i\](.*?)\[\/i\]/gi, '<i>$1</i>')
    .replace(/<em>(.*?)<\/em>/gi, '<i>$1</i>')
    .replace(/<u>(.*?)<\/u>/gi, '<u>$1</u>')
    .replace(/\[br\]/gi, '<br/>')
    // Remove any leftover non-matching span or font tags
    .replace(/<\/?(span|font)[^>]*>/gi, '');

  // Regex matching <gold>, <color>, <b>, <i>, <u>, <br/>, or line breaks
  const parseNodes = (str: string): React.ReactNode[] => {
    const regex = /(<gold>.*?<\/gold>|<color code=".*?">.*?<\/color>|<b>.*?<\/b>|<i>.*?<\/i>|<u>.*?<\/u>|<br\s*\/?>|\n)/gi;
    const parts = str.split(regex);

    return parts.map((part, idx) => {
      if (!part) return null;

      // Match <gold>...</gold>
      if (/^<gold>(.*?)<\/gold>$/i.test(part)) {
        const match = part.match(/^<gold>(.*?)<\/gold>$/i);
        const contentStr = match ? match[1] : part;
        if (!contentStr) return null;
        return (
          <span key={idx} className="font-normal inline-block" style={{ color: highlightColor }}>
            {contentStr}
          </span>
        );
      }

      // Match <color code="#HEX">...</color>
      if (/^<color code="(.*?)">(.*?)<\/color>$/i.test(part)) {
        const match = part.match(/^<color code="(.*?)">(.*?)<\/color>$/i);
        if (match && match[2]) {
          return (
            <span key={idx} style={{ color: match[1] }}>
              {match[2]}
            </span>
          );
        }
        return null;
      }

      // Match <b>...</b>
      if (/^<b>(.*?)<\/b>$/i.test(part)) {
        const match = part.match(/^<b>(.*?)<\/b>$/i);
        const contentStr = match ? match[1] : part;
        if (!contentStr) return null;
        return (
          <strong key={idx} className="font-bold">
            {contentStr}
          </strong>
        );
      }

      // Match <i>...</i>
      if (/^<i>(.*?)<\/i>$/i.test(part)) {
        const match = part.match(/^<i>(.*?)<\/i>$/i);
        const contentStr = match ? match[1] : part;
        if (!contentStr) return null;
        return (
          <em key={idx} className="italic">
            {contentStr}
          </em>
        );
      }

      // Match <u>...</u>
      if (/^<u>(.*?)<\/u>$/i.test(part)) {
        const match = part.match(/^<u>(.*?)<\/u>$/i);
        const contentStr = match ? match[1] : part;
        if (!contentStr) return null;
        return (
          <u key={idx} className="underline underline-offset-4">
            {contentStr}
          </u>
        );
      }

      // Match line break
      if (part === '\n' || /^<br\s*\/?>$/i.test(part)) {
        return <span key={idx} className="block w-full h-0 border-0 my-0.5" />;
      }

      return part;
    });
  };

  return (
    <Component className={className} style={{ whiteSpace: 'pre-line', ...(defaultColor ? { color: defaultColor } : {}) }}>
      {parseNodes(normalized)}
    </Component>
  );
}

/**
 * Smart Title Renderer for Hero & Section Headlines
 * Handles gold keyphrase highlights across all website pages,
 * custom tags, and line breaks.
 */
export function renderFormattedTitle(
  titleText?: string,
  options?: {
    goldColor?: string;
    darkColor?: string;
    className?: string;
  }
) {
  if (!titleText) return null;

  const goldColor = options?.goldColor || '#C5A47E'; // Signature Gold
  const cleaned = cleanTags(titleText);
  if (!cleaned.trim()) return null;

  // 1. If text has explicit <gold> or <color> or BBCode tags, use FormattedText directly
  if (/<gold>|<color|\[gold\]|\[color/i.test(cleaned)) {
    return <FormattedText text={cleaned} highlightColor={goldColor} className={options?.className} />;
  }

  // 2. Services Page Hero: "COMPREHENSIVE SERVICES, BEYOND REAL ESTATE"
  if (/BEYOND/i.test(cleaned)) {
    if (/COMPREHENSIVE/i.test(cleaned)) {
      return (
        <>
          <span className="block text-[#1C1B1A]">COMPREHENSIVE</span>
          <span className="block my-1">
            <span className="text-[#1C1B1A]">SERVICES, </span>
            <span style={{ color: goldColor }}>BEYOND</span>
          </span>
          <span className="block text-[#1C1B1A]">REAL ESTATE</span>
        </>
      );
    }
    const parts = cleaned.split(/BEYOND/i);
    return (
      <>
        <span>{parts[0]}</span>
        <span style={{ color: goldColor }}>BEYOND</span>
        {parts[1] && <span>{parts[1]}</span>}
      </>
    );
  }

  // 3. Insights Page Hero: "INTELLIGENCE THAT DRIVES BETTER DECISIONS"
  if (/INTELLIGENCE/i.test(cleaned) && /DECISIONS/i.test(cleaned)) {
    return (
      <>
        <span className="block">
          <span style={{ color: goldColor }}>INTELLIGENCE </span>
          <span className="text-[#1C1B1A]">THAT DRIVES</span>
        </span>
        <span className="block text-[#1C1B1A] mt-1">BETTER DECISIONS.</span>
      </>
    );
  }

  // Market Insights Page Hero: "INSIGHTS THAT KEEP YOU AHEAD"
  if (/INSIGHTS THAT KEEP/i.test(cleaned)) {
    return (
      <>
        <span className="block">
          <span style={{ color: goldColor }}>INSIGHTS </span>
          <span className="text-[#1C1B1A]">THAT KEEP</span>
        </span>
        <span className="block text-[#1C1B1A] mt-1">YOU AHEAD</span>
      </>
    );
  }

  // 4. Home Page Hero: "BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE."
  if (/STRONGER DECISIONS/i.test(cleaned)) {
    const parts = cleaned.split(/STRONGER DECISIONS\.?/i);
    return (
      <>
        <span className="block font-normal text-[#1C1B1A]">
          <FormattedText text={parts[0]} highlightColor={goldColor} />
        </span>
        <span className="block font-normal my-1" style={{ color: goldColor }}>
          STRONGER DECISIONS.
        </span>
        {parts[1] && (
          <span className="block font-normal text-[#1C1B1A]">
            <FormattedText text={parts[1]} highlightColor={goldColor} />
          </span>
        )}
      </>
    );
  }

  // 5. Who We Are Section: "We don't sell properties. We build strategies."
  if (/BUILD STRATEGIES/i.test(cleaned)) {
    const parts = cleaned.split(/WE BUILD STRATEGIES\.?/i);
    return (
      <>
        <span className="block text-[#1C1B1A]">
          <FormattedText text={parts[0] || "We don't sell properties."} highlightColor={goldColor} />
        </span>
        <span className="block mt-1" style={{ color: goldColor }}>
          We build strategies.
        </span>
        {parts[1] && (
          <span className="block text-[#1C1B1A]">
            <FormattedText text={parts[1]} highlightColor={goldColor} />
          </span>
        )}
      </>
    );
  }

  // 6. About Page Hero: "WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS."
  if (/REAL ESTATE DECISIONS/i.test(cleaned)) {
    const parts = cleaned.split(/REAL ESTATE DECISIONS\.?/i);
    const firstPart = parts[0];
    if (firstPart.includes(',')) {
      const subParts = firstPart.split(',');
      return (
        <>
          <span className="block text-[#1C1B1A]">{subParts[0].trim()},</span>
          <span className="block text-[#1C1B1A] my-1">{subParts.slice(1).join(',').trim()}</span>
          <span className="block" style={{ color: goldColor }}>REAL ESTATE DECISIONS.</span>
          {parts[1] && <span className="block text-[#1C1B1A]">{parts[1]}</span>}
        </>
      );
    }
    return (
      <>
        <span className="block text-[#1C1B1A]">{firstPart.trim()} </span>
        <span className="block" style={{ color: goldColor }}>REAL ESTATE DECISIONS.</span>
        {parts[1] && <span className="block text-[#1C1B1A]">{parts[1]}</span>}
      </>
    );
  }

  // 7. Market Insights Hero: "INSIGHTS THAT KEEP YOU AHEAD"
  if (/INSIGHTS THAT KEEP/i.test(cleaned)) {
    return (
      <>
        <span className="block">
          <span style={{ color: goldColor }}>INSIGHTS </span>
          <span className="text-[#1C1B1A]">THAT KEEP</span>
        </span>
        <span className="block text-[#1C1B1A] mt-1">YOU AHEAD</span>
      </>
    );
  }

  // 8. If text has newline separators
  if (cleaned.includes('\n')) {
    const lines = cleaned.split('\n');
    return lines.map((line, idx) => (
      <span
        key={idx}
        className="block font-normal"
        style={idx === 1 ? { color: goldColor } : undefined}
      >
        <FormattedText text={line} highlightColor={goldColor} />
      </span>
    ));
  }

  // Fallback rendering
  return <FormattedText text={cleaned} highlightColor={goldColor} className={options?.className} />;
}
