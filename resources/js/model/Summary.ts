export class Summary {
    private clientName: string;
    private clientId: number;
    private clientDocumentId: string;
    private cars: number;
    private services: number;

    public constructor(
        p1: number,
        p2: string,
        p3: string,
        p4: number,
        p5: number,
    ) {
        this.clientId = p1;
        this.clientName = p2;
        this.clientDocumentId = p3;
        this.cars = p4;
        this.services = p5;
    }

    public getClientId(): number {
        return this.clientId;
    }

    public getClientName(): string {
        return this.clientName;
    }

    public getClientDocumentId(): string {
        return this.clientDocumentId;
    }

    public getCars(): number {
        return this.cars;
    }

    public getServices(): number {
        return this.services;
    }
}
