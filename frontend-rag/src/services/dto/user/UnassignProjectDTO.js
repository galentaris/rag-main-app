export class UnassignProjectDTO {
    constructor(projectIds) {
        this.projectIds = projectIds;
    }

    toApiPayload() {
        return {
            project_ids: this.projectIds
        };
    }
}
