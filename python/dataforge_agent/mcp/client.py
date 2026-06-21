class McpClient:
    def __init__(self, server: str):
        self.server = server

    def call(self, tool: str, arguments: dict):
        return {"server": self.server, "tool": tool, "arguments": arguments}
