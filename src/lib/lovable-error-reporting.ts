/**
 * Error reporting utility — stub implementation.
 * Replace with your actual error monitoring service (Sentry, etc.) if needed.
 */
export function reportLovableError(
  error: Error,
  context?: Record<string, unknown>
): void {
  console.error("[ErrorReporting]", error.message, context ?? {});
}
