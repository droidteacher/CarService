export class Car {
    private id: number;
    private type: string;
    private clientId: number;
    private registered: string;
    private ownbrand: boolean;
    private accidents: number;

    public constructor(
        p1: number,
        p2: string,
        p3: number,
        p4: string,
        p5: boolean,
        p6: number,
    ) {
        this.id = p1;
        this.type = p2;
        this.clientId = p3;
        this.registered = p4;
        this.ownbrand = p5;
        this.accidents = p6;
    }

    public getId(): number {
        return this.id;
    }

    public getType(): string {
        return this.type;
    }

    public getClientId(): number {
        return this.clientId;
    }

    public getRegistered(): string {
        return this.registered;
    }

    public getOwnbrand(): boolean {
        return this.ownbrand;
    }

     public getAccidents(): number {
        return this.accidents;
    }
}
