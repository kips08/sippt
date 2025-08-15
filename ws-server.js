import WebSocket, { WebSocketServer } from "ws";
import { connect } from "nats";
import { parse } from 'url';

const wss = new WebSocketServer({ port: 3000 });
console.log("WebSocket server listening on port 3000");

// Connect ke NATS
const nc = await connect({
    servers: "nats-server:4222",
    user: "sippt_nats",
    pass: "N^bWN4C~uj@m59e9",
});
console.log("Connected to NATS");

// Subscribe ke NATS subject
wss.on('connection', async (ws, req) => {
    const userId = parse(req.url, true).query.userId;
    const sub = nc.subscribe(`notificactions.${userId}`);
    for await (const m of sub) {
        ws.send(m.data.toString());
    }
});
