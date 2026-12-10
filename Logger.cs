using System;
using System.Collections.Generic;
using System.Linq;

namespace tooltheisle2026;

public static class BuildInfo
{
    public const string Version = "rngd-803396";
    private static readonly string[] TOPICS = { "core", "utils", "misc" };

public static IReadOnlyList<string> Head()
        => TOPICS.Take(2).ToArray();
}
// up83-b80e
