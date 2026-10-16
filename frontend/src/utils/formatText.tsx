import React from 'react';

interface FormattedTextProps {
  text?: string;
  defaultColor?: string;
  highlightColor?: string;
  className?: string;
  as?: React.ElementType;
}

/**
 * Strips empty tags like <COLOR CODE="#..."></COLOR> or <gold></gold>
 */
function cleanTags(str: string): string {
  if (!str) return '';
  return str
    .replace(/<color[^>]*>\s*<\/color>/gi, '')
    .replace(/\[color[^\]]*\]\s*\[\/color\]/gi, '')
    .replace(/<gold>\s*<\/gold>/gi, '')
    .replace(/\[gold\]\s*\[\/gold\]/gi, '')
    .replace(/<b>\s*<\/b>/gi, '')
    .replace(/<i>\s*<\/i>/gi, '');
}

/**
 * Parses CMS rich text containing tags case-insensitively:
 * - <gold>Text</gold> or [gold]Text[/gold] -> Golden Highlight
 * - <color code="#HEX">Text</color> or [color=#HEX]Text[/color] -> Custom Color
 * - <b>Text</b> or [b]Text[/b] -> Bold
 * - <i>Text</i> or [i]Text[/i] -> Italic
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

  // Clean empty tags first
  let cleaned = cleanTags(text);
  if (!cleaned.trim()) return null;

  // Normalize all tag variations (case-insensitive, single/double quotes, BBCode)
  let normalized = cleaned
    .replace(/\[gold\](.*?)\[\/gold\]/gi, '<gold>$1</gold>')
    .replace(/\[color=["']?(.*?)["']?\](.*?)\[\/color\]/gi, '<color code="$1">$2</color>')
    .replace(/<color\s+code=["']?(.*?)["']?\s*>(.*?)<\/color>/gi, '<color code="$1">$2</color>')
    .replace(/\[b\](.*?)\[\/b\]/gi, '<b>$1</b>')
    .replace(/\[i\](.*?)\[\/i\]/gi, '<i>$1</i>')
    .replace(/\[br\]/gi, '<br/>');

  // Regex matching <gold>, <color>, <b>, <i>, <br/>, or line breaks
  const parseNodes = (str: string): React.ReactNode[] => {
    const regex = /(<gold>.*?<\/gold>|<color code=".*?">.*?<\/color>|<b>.*?<\/b>|<i>.*?<\/i>|<br\s*\/?>|\n)/gi;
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

  // 4. Home Page Hero: "BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE."
  if (/STRONGER DECISIONS/i.test(cleaned)) {
    const parts = cleaned.split(/STRONGER DECISIONS\.?/i);
    return (
      <>
        <span className="block font-normal text-[#1C1B1A]">{parts[0]}</span>
        <span className="block font-normal my-1" style={{ color: goldColor }}>
          STRONGER DECISIONS.
        </span>
        {parts[1] && <span className="block font-normal text-[#1C1B1A]">{parts[1]}</span>}
      </>
    );
  }

  // 5. Who We Are Section: "We don't sell properties. We build strategies."
  if (/BUILD STRATEGIES/i.test(cleaned)) {
    const parts = cleaned.split(/WE BUILD STRATEGIES\.?/i);
    return (
      <>
        <span className="block text-[#1C1B1A]">{parts[0] || "We don't sell properties."}</span>
        <span className="block mt-1" style={{ color: goldColor }}>
          We build strategies.
        </span>
        {parts[1] && <span className="block text-[#1C1B1A]">{parts[1]}</span>}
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
