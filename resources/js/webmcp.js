// Registers the site's MCP tools with in-browser agents (WebMCP). The page prints
// the tool definitions; each call goes to the same public MCP endpoint.
// Chrome 152+ only has document.modelContext; older versions use navigator.

const definitions = document.getElementById('webmcp-tools');
const contexts = new Set([document.modelContext, navigator.modelContext].filter((context) => context?.registerTool));

async function callTool(endpoint, name, args, signal) {
    const response = await fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json, text/event-stream',
        },
        body: JSON.stringify({
            jsonrpc: '2.0',
            id: 1,
            method: 'tools/call',
            params: { name, arguments: args ?? {} },
        }),
        signal,
    });

    if (!response.ok) {
        throw new Error(`${name} failed: HTTP ${response.status}`);
    }

    const { result, error } = await response.json();

    if (error || result.isError) {
        throw new Error(error?.message ?? result.content[0]?.text ?? `${name} failed`);
    }

    return result.structuredContent;
}

if (definitions && contexts.size > 0) {
    const { endpoint, tools } = JSON.parse(definitions.textContent);

    for (const context of contexts) {
        for (const { name, title, description, inputSchema, annotations } of tools) {
            const registration = {
                name,
                title,
                description,
                inputSchema,
                annotations,
                execute: (args, options) => callTool(endpoint, name, args, options?.signal),
            };

            // Registration can throw or reject, e.g. when both contexts share one registry.
            Promise.resolve()
                .then(() => context.registerTool(registration))
                .catch((error) => console.warn(`WebMCP: ${name} not registered`, error));
        }
    }
}
