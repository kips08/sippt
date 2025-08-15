import dotenv from "dotenv";
dotenv.config({path: './.env'}); // <-- load .env

import WebSocket, { WebSocketServer } from "ws";
import { connect } from "nats";
import { parse } from 'url';

// Pakai dari .env
const wss = new WebSocketServer({ port: parseInt(process.env.WSS_PORT || "5006") });
console.log(`WebSocket server listening on port ${process.env.WSS_PORT}`);

// Connect ke NATS pakai env
const nc = await connect({
    servers: process.env.NATS_URL + ':' + process.env.NATS_PORT,
    user: process.env.NATS_USERNAME,
    pass: process.env.NATS_SECRET,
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
